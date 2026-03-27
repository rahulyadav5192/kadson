<?php

namespace App\Http\Controllers\Backend;


use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Auth;

use App\Models\Galleries;
use App\Models\AdminActivities;


class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:gallery-list|gallery-create|gallery-edit|gallery-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:gallery-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:gallery-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:gallery-delete', ['only' => ['destroy']]);
        date_default_timezone_set('Asia/Dubai');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Galleries::orderBy('order_no', 'ASC')->select('id', 'name', 'image', 'status', 'order_no')->get();

        return view('backend.gallery.index', compact('data'));
    }

    public function updateOrder(Request $request)
    {
        $tasks = Galleries::all();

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
            'activity' => 'updated order no of Our gallery section',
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
        return view('backend.gallery.create');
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
            'name'              => 'required',
            'gallery' => 'required|array',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        ]);

        if ($request->hasFile('gallery')) {
            $destinationPath = public_path('/uploads/gallery');
            $imagePaths = [];

            foreach ($request->file('gallery') as $image) {
                $name               = time() . rand(1,1000).'.' . $image->getClientOriginalExtension();
                $destinationPath    = public_path('/uploads/gallery');
                $image->move($destinationPath, $name);
                $imagePaths[] = $name; // Store the image paths in an array to use later when creating the Galleries records.
            }

            // Now you can create the Galleries records for each image path:
            foreach ($imagePaths as $path) {
                Galleries::create([
                    'name'      =>  $request->name,
                    'image'     =>  $path,
                    'order_no'  =>  1,
                    'status'    =>  $request->active ? 1 : 0 ?? 0,
                ]);
            }
        }



        // if ($request->hasFile('gallery')) {
        //     $image              = $request->file('gallery');
        //     $name               = time() . '.' . $image->getClientOriginalExtension();
        //     $destinationPath    = public_path('/uploads/gallery');
        //     $image->move($destinationPath, $name);
        // }

        // Galleries::create([
        //     'name'      =>  $request->name,
        //     'image'     =>  $name,
        //     'order_no'  =>  1,
        //     'status'    =>  $request->active ? 1 : 0 ?? 0,
        // ]);

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'added new image for gallery',
        ]);

        return redirect()->route('gallery.index')
            ->with('success', 'Image uploaded successfully');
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
        $data = Galleries::find($id);

        return view('backend.gallery.edit', compact('data'));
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
            'name'              => 'required',
            'gallery' => 'required|array',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        ]);

        $data = Galleries::find($id);
        $data->name   = $request->input('name');
        $data->status = $request->active ? 1 : 0 ?? 0;

         if ($request->hasFile('gallery')) {
            $destinationPath = public_path('/uploads/gallery');
            $imagePaths = [];

            foreach ($request->file('gallery') as $image) {
                $name               = time() . rand(1,1000).'.' . $image->getClientOriginalExtension();
                $destinationPath    = public_path('/uploads/gallery');
                $image->move($destinationPath, $name);
               $data->image = $name;
            }

         
        }
       
        $data->save();

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'updated gallery image',
        ]);

        return redirect()->route('gallery.index')
            ->with('success', 'Gallery image updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("galleries")->where('id', $id)->delete();
        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'deleted gallery details'
        ]);

        return redirect()->route('gallery.index')
            ->with('success', 'Gallery details deleted successfully');
    }
}
