<?php
    
namespace App\Http\Controllers\Backend;


use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Auth;

use App\Models\FeaturedProducts;
use App\Models\ProductItems;
use App\Models\AdminActivities;

    
class FeaturedProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
         $this->middleware('permission:featured-products-list|featured-products-create|featured-products-edit|featured-products-delete', ['only' => ['index','store']]);
         $this->middleware('permission:featured-products-create', ['only' => ['create','store']]);
         $this->middleware('permission:featured-products-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:featured-products-delete', ['only' => ['destroy']]);
         date_default_timezone_set('Asia/Dubai');
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = FeaturedProducts::select('featured_products.id','product_items.name','featured_products.image','featured_products.status','featured_products.order_no','featured_products.category')
                    ->leftJoin('product_items','featured_products.product_items_id','=','product_items.id')
                    ->orderBy('order_no','ASC')
                    ->get();

        return view('backend.featured_product.index',compact('data'));
    }

    public function updateOrder(Request $request)
    {
        $tasks = FeaturedProducts::all();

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
                'activity' => 'updated order no of featured products',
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
        $product_items = ProductItems::where('status',1)->pluck('name','id');
        return view('backend.featured_product.create',compact('product_items'));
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
            'image'     =>  'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'product_items_id'     =>  ['required'],
            // 'product_items_id'     =>  ['unique:featured_products'],
        ]);
    
        if ($request->hasFile('image')) {
            $image              = $request->file('image');
            $name               = time().'.'.$image->getClientOriginalExtension();
            $destinationPath    = public_path('/uploads/featured_products');
            $image->move($destinationPath, $name);
        }
        FeaturedProducts::create([
            'product_items_id'  =>  $request->product_items_id,
            'category'  =>  $request->category,
            'order_no'          =>  1,
            'image'          =>  $name,
            'status'            =>  $request->active ? 1 : 0 ?? 0,
        ]);

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'added new featured product',
        ]);
    
        return redirect()->route('featured-products.index')
                        ->with('success','Featured product added successfully');
    }
   
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("featured_products")->where('id',$id)->delete();
        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'deleted featured product details of '.$id,
        ]);

        return redirect()->route('featured-products.index')
                        ->with('success','Featured Product deleted successfully');
    }
}