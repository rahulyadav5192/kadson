<?php
    
namespace App\Http\Controllers\Backend;


use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Auth;

use App\Models\Banners;
use App\Models\StickyImages;
use App\Models\AdminActivities;
use App\Models\ProductItems;   

class StickyImagesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
         $this->middleware('permission:sticky-images-list|sticky-images-create|sticky-images-edit|sticky-images-delete', ['only' => ['index','store']]);
         $this->middleware('permission:sticky-images-create', ['only' => ['create','store']]);
         $this->middleware('permission:sticky-images-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:sticky-images-delete', ['only' => ['delete']]);
         date_default_timezone_set('Asia/Dubai');
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = StickyImages::orderBy('order_no', 'ASC')
        ->select('sticky_images.id', 'product_items.name', 'product_items.name', 'product_items.image', 'product_items.status', 'product_items.order_no')
        ->leftJoin('product_items', 'sticky_images.product_id', '=', 'product_items.id')
       
        ->get();
        return view('backend.sticky_images.index',compact('data'));
    }

    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $productItems = ProductItems::where('status', 1)->pluck('name', 'id');
        return view('backend.sticky_images.create', compact('productItems'));
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        // $this->validate($request, [
        //     'sticky_image'     =>  'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        // ]);
    
        // if ($request->hasFile('sticky_image')) {
        //     $image              = $request->file('sticky_image');
        //     $name               = time().'.'.$image->getClientOriginalExtension();
        //     $destinationPath    = public_path('/uploads/sticky_image');
        //     $image->move($destinationPath, $name);
        // }
        
        StickyImages::create([
            // 'title'           =>  $request->title,
            // 'image'           =>  $name,
            // 'status'          =>  $request->active ? 1 : 0 ?? 0,
            // 'button_link'     =>  $request->button_link,
            'product_id'           =>  $request->product_id,
            'status'          =>  $request->active ? 1 : 0 ?? 0,
        ]);

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'added new Sticky Images',
        ]);
    
        return redirect()->route('sticky-images.index')
                        ->with('success','Images added successfully');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /*public function show($id)
    {
        $role = Role::find($id);
        $rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
            ->where("role_has_permissions.role_id",$id)
            ->get();
    
        return view('backend.roles.show',compact('role','rolePermissions'));
    }*/
    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $productItems = ProductItems::where('status', 1)->pluck('name', 'id');
        $data = StickyImages::find($id);
   
    return view('backend.sticky_images.edit',compact('data','productItems'));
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
        // $this->validate($request, [
        //     'sticky_image'     =>  'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        // ]);

        $data = StickyImages::find($id);
        $data->product_id  = $request->product_id;
        // $data->title        = $request->input('title');
        // $data->status       = $request->active ? 1 : 0 ?? 0;
        // $data->button_link  = $request->button_link;
    
        // if ($request->hasFile('sticky_image')) {
        //     $image              = $request->file('sticky_image');
        //     $name               = time().'.'.$image->getClientOriginalExtension();
        //     $destinationPath    = public_path('/uploads/sticky_image');
        //     $image->move($destinationPath, $name);
        //     $data->image = $name;
        // }
        $data->save();
        
        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'updated banner details of '.$request->input('name'),
        ]);
    
        return redirect()->route('sticky-images.index')
                        ->with('success','Details updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        DB::table("sticky_images")->where('id',$id)->delete();
            $admin_activity = AdminActivities::create([
                'user_id' => Auth::user()->id,
                'activity' => 'Deleted details of '.$id,
            ]);
        return redirect()->route('sticky-images.index')
                        ->with('success','Details deleted successfully');
    }
}