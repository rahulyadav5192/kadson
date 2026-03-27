<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Auth;

use App\Models\Product;
use App\Models\ProductItems;
use App\Models\Categories;
use App\Models\SubCategories;
use App\Models\ItemImages;
use App\Models\AdminActivities;
use App\Models\RelatedProducts;

class ProductItemsController extends Controller
{
    private const BASE_MATERIAL_OPTIONS = [
        'Standard Optical Crystal' => 'Standard Optical Crystal',
        'Premium Black Marble' => 'Premium Black Marble',
        'Rosewood Finish' => 'Rosewood Finish',
        'Other' => 'Other',
    ];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:product-items-list|product-items-create|product-items-edit|product-items-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:product-items-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:product-items-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:product-items-delete', ['only' => ['destroy']]);

        $this->middleware('permission:item-images-list|item-images-create|item-images-edit|item-images-delete', ['only' => ['showImages']]);
        $this->middleware('permission:item-images-create', ['only' => ['addImages', 'saveImages']]);
        $this->middleware('permission:item-images-delete', ['only' => ['remImages']]);
        date_default_timezone_set('Asia/Dubai');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = ProductItems::orderBy('order_no', 'ASC')
            ->select(
                'product_items.id',
                'product_items.product_code',
                'product_items.name',
                'product_items.image',
                'product_items.status',
                'product_items.order_no',
                'categories.name as category_name',
                'sub_categories.name as sub_category_name'
            )
            ->leftJoin('categories', 'product_items.category_id', '=', 'categories.id')
            ->leftJoin('sub_categories', 'product_items.sub_category_id', '=', 'sub_categories.id')
            ->get();

        return view('backend.product_items.index', compact('data'));
    }

    public function updateOrder(Request $request)
    {
        $tasks = ProductItems::all();

        foreach ($tasks as $task) {
            $id = $task->id;

            foreach ($request->order as $order) {
                if ($order['id'] == $id) {
                    $task->update(['order_no' => $order['position']]);
                }
            }
        }

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'updated order no of product items section',
        ]);

        return response('Update Successfully.', 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Categories::where('status', 1)->pluck('name', 'id');
        $subCategories = SubCategories::where('status', 1)
            ->orderBy('name', 'ASC')
            ->get(['id', 'name', 'category_id']);
        $products = ProductItems::where('status', 1)->pluck('name', 'id');
        $baseMaterials = self::BASE_MATERIAL_OPTIONS;

        return view('backend.product_items.create', compact('categories', 'subCategories', 'products', 'baseMaterials'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $this->validate($request, [
            'service_image'         =>  'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'product_code'          =>  'nullable|string|max:255',
            'heights'               =>  'nullable|array',
            'heights.*'             =>  'nullable|string|max:50',
            'base_material'         =>  'nullable|string|max:255',
            'sub_category_id'       =>  'nullable|exists:sub_categories,id',
        ]);

        if ($request->hasFile('service_image')) {
            $image              = $request->file('service_image');
            $name               = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath    = public_path('/uploads/product_items');
            $image->move($destinationPath, $name);
        }

        $heights = collect($request->input('heights', []))
            ->map(function ($height) {
                return trim((string) $height);
            })
            ->filter(function ($height) {
                return $height !== '';
            })
            ->values()
            ->all();

        $productName = trim((string) $request->input('name', ''));
        $productLabel = $productName !== '' ? $productName : 'Product';

        $product = ProductItems::create([
            'product_code'              =>  $request->input('product_code') ?: null,
            'name'                      =>  $productName !== '' ? $productName : null,
            'image'                     =>  $name,
            'category_id'                =>  $request->category_id,
            'sub_category_id'           =>  $request->sub_category_id ?: null,
            'description'               =>  $request->description,
            'heights'                   =>  $heights,
            'base_material'             =>  $request->base_material ?: null,
            'status'                    =>  $request->active ? 1 : 0 ?? 0,

        ]);
        $product_id = $product->id;

        // if (isset($request->product_id)) {
        //     foreach ($request->product_id as $obj) {
        //         RelatedProducts::create([ i ednd hsiwe jusni hr a hskof rahul yadsvus iw gtw frwybi
        
        //             'product_id' => $product_id,
        //             'related_product_id' => $obj
        //         ]);
        //     }
        // }

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'added new product  ' . $productLabel,
        ]);

        return redirect()->route('product-items.index')
            ->with('success', 'Product  added successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data           =   ProductItems::find($id);
        $categories = Categories::where('status', 1)->pluck('name', 'id');
        $subCategories = SubCategories::where('status', 1)
            ->orderBy('name', 'ASC')
            ->get(['id', 'name', 'category_id']);
        $baseMaterials = self::BASE_MATERIAL_OPTIONS;
        // $related_products = ProductItems::where('status', 1)->pluck('name', 'id');

        // $selected_products = RelatedProducts::select('product_items.name', 'product_items.id')
        //     ->leftJoin('product_items', 'product_items.id', '=', 'related_products.related_product_id')
        //     ->where('related_products.product_id', $id)
        //     ->get();

        return view('backend.product_items.edit', compact('data', 'categories', 'subCategories', 'baseMaterials'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'service_image'         => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'product_code'          => 'nullable|string|max:255',
            'heights'               => 'nullable|array',
            'heights.*'             => 'nullable|string|max:50',
            'base_material'         => 'nullable|string|max:255',
            'sub_category_id'       => 'nullable|exists:sub_categories,id',
        ]);

        $heights = collect($request->input('heights', []))
            ->map(function ($height) {
                return trim((string) $height);
            })
            ->filter(function ($height) {
                return $height !== '';
            })
            ->values()
            ->all();

        $data = ProductItems::find($id);
        $productName = trim((string) $request->input('name', ''));
        $productLabel = $productName !== '' ? $productName : 'Product';
        $data->product_code             = $request->input('product_code') ?: null;
        $data->name                     = $productName !== '' ? $productName : null;
        $data->category_id               = $request->input('category_id');
        $data->sub_category_id           = $request->input('sub_category_id') ?: null;
        $data->description              = $request->input('description');
        $data->heights                  = $heights;
        $data->base_material            = $request->input('base_material') ?: null;

        $data->status                   = $request->active ? 1 : 0 ?? 0;

        if ($request->hasFile('service_image')) {
            $image              = $request->file('service_image');
            $name               = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath    = public_path('/uploads/product_items');
            $image->move($destinationPath, $name);
            $data->image = $name;
        }

        DB::beginTransaction();
        try {

            $data->save();

            // RelatedProducts::where('product_id', $id)->delete();

            // if (isset($request->product_id)) {
            //     foreach ($request->product_id as $obj) {
            //         RelatedProducts::create([
            //             'product_id' => $id,
            //             'related_product_id' => $obj
            //         ]);
            //     }
            // }

            $admin_activity =   AdminActivities::create([
                'user_id'   =>  Auth::user()->id,
                'activity'  =>  'updated product items details of ' . $productLabel,
            ]);
            DB::commit();

            return redirect()->route('product-items.index')
                ->with('success', 'Details updated successfully');
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
        return back()->with('error', 'Update failed');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("product_items")->where('id', $id)->delete();
        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'deleted product    ' . $id,
        ]);
        return redirect()->route('product-items.index')
            ->with('success', 'products  details deleted successfully');
    }

    public function showImages($item_id)
    {
        $data = ItemImages::orderBy('order_no', 'ASC')
            ->select('item_images.id', 'item_images.name', 'item_images.image', 'item_images.status', 'item_images.order_no', 'product_items.name as item_name')
            ->leftJoin('product_items', 'item_images.item_id', '=', 'product_items.id')
            ->where('item_images.item_id', $item_id)
            ->get();
        $item = ProductItems::find($item_id);

        return view('backend.product_items.images_index', compact('data', 'item'));
    }

    public function addImages($item_id)
    {
        $item = ProductItems::find($item_id);
        return view('backend.product_items.images_create', compact('item'));
    }

    public function saveImages(Request $request, $item_id)
    {
$product_image_small_name='';
        if ($request->hasFile('image')) {
            $product_image              = $request->file('image');
            $product_image_name         = time() . 'l.' . $product_image->getClientOriginalExtension();
            $destinationPath            = public_path('/uploads/product_items');
            $product_image->move($destinationPath, $product_image_name);
        }

        if ($request->hasFile('product_image_small')) {
            $img              = $request->file('product_image_small');
            $product_image_small_name         = time() . 'l.' . $img->getClientOriginalExtension();
            $destinationPath            = public_path('/uploads/product_items');
            $img->move($destinationPath, $product_image_small_name);
        }



        ItemImages::create([
            'name'                  =>  $request->name,
            'image'                 =>  $product_image_name,
            'product_image_small'   =>  $product_image_small_name,
            'item_id'               =>  $item_id,
            'order_no'              =>  1,
            'status'                =>  $request->active ? 1 : 0 ?? 0,
        ]);

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'added new items image' . $request->name,
        ]);

        return redirect()->route('items.showImages', $item_id)
            ->with('success', 'Items image added successfully');
    }

    public function updateImageOrder(Request $request)
    {
        $tasks = ItemImages::all();

        foreach ($tasks as $task) {
            $id = $task->id;

            foreach ($request->order as $order) {
                if ($order['id'] == $id) {
                    $task->update(['order_no' => $order['position']]);
                }
            }
        }

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'updated order no of item images section',
        ]);

        return response('Update Successfully.', 200);
    }

    public function remImages($id)
    {
        $details = ItemImages::find($id);
        $details->delete();
        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'deleted item images details of ' . $details->name,
        ]);

        return redirect()->route('items.showImages', $details->item_id)
            ->with('success', 'items images details deleted successfully');
    }
}
