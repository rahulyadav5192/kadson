<?php
    
namespace App\Http\Controllers\Backend;


use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Auth;

use App\Models\BlogCategory;
use App\Models\Blog;
use App\Models\AdminActivities;

    
class BlogsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
         $this->middleware('permission:blogs-list|blogs-create|blogs-edit|blogs-delete', ['only' => ['index','store']]);
         $this->middleware('permission:blogs-create', ['only' => ['create','store']]);
         $this->middleware('permission:blogs-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:blogs-delete', ['only' => ['destroy']]);
         date_default_timezone_set('Asia/Dubai');
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Blog::orderBy('order_no','ASC')->select('id','blog_name','status','order_no')->get();

        return view('backend.blogs.index',compact('data'));
    }

    public function updateOrder(Request $request)
    {
        $tasks = Blog::all();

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
                'activity' => 'updated order no of Blog section',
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
        $categories = BlogCategory::where('status',1)->pluck('category_name','id');
        return view('backend.blogs.create',compact('categories'));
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
            'category_id'   =>  'required',
            'blog_name'     =>  'required',
            'blog_image'    =>  'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        ]);

        if ($request->hasFile('blog_image')) {
            $image              = $request->file('blog_image');
            $name               = time().'.'.$image->getClientOriginalExtension();
            $destinationPath    = public_path('/uploads/blogs');
            $image->move($destinationPath, $name);
        }
    
        Blog::create([
            'category_id'           =>  $request->category_id,
            'blog_name'             =>  $request->blog_name,
            'short_description'     =>  $request->short_description,
            'blog_image'            =>  $name,
            'blog_date'             =>  date('Y-m-d',strtotime($request->blog_date)),
            'order_no'              =>  1,
            'status'                =>  $request->active ? 1 : 0 ?? 0,
        ]);

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'added new blog',
        ]);
    
        return redirect()->route('blogs.index')
                        ->with('success','Blog added successfully');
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
        $categories = BlogCategory::where('status',1)->pluck('category_name','id');

        $data = Blog::find($id);
    
        return view('backend.blogs.edit',compact('data','categories'));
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
            'category_id'   =>  'required',
            'blog_name'     =>  'required',
            'blog_image'    =>  'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        ]);

        $data   =   Blog::find($id);

        if ($request->hasFile('blog_image')) {
            $image              = $request->file('blog_image');
            $name               = time().'.'.$image->getClientOriginalExtension();
            $destinationPath    = public_path('/uploads/blogs');
            $image->move($destinationPath, $name);
            $data->blog_image   =   $name;
        }

        $data->category_id          =   $request->category_id;
        $data->blog_name            =   $request->blog_name;
        $data->short_description    =   $request->short_description;
        $data->blog_date            =   date('Y-m-d',strtotime($request->blog_date));
        $data->status               =   $request->active ? 1 : 0 ?? 0;
        $data->save();
        
        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'updated blog details of '.$request->input('name'),
        ]);
    
        return redirect()->route('blogs.index')
                        ->with('success','Details updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("blogs")->where('id',$id)->delete();
        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'deleted blog details of '.$id,
        ]);

        return redirect()->route('blogs.index')
                        ->with('success','blog details deleted successfully');
    }
}