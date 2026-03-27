<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AdminActivities;
use App\Models\ServicePages;
use Auth;
use DB;
use Illuminate\Http\Request;

class ServicePagesController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Dubai');
    }

    public function index()
    {
        $data = ServicePages::orderBy('order_no', 'ASC')->get();
        return view('backend.service_pages.index', compact('data'));
    }

    public function create()
    {
        return view('backend.service_pages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'short_title' => 'required|string|max:255',
            'main_title' => 'required|string|max:255',
            'service_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:4096',
            'description' => 'nullable|string',
        ]);

        $imageName = '';
        if ($request->hasFile('service_image')) {
            $image = $request->file('service_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/uploads/service_pages');
            if (!is_dir($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $image->move($destinationPath, $imageName);
        }

        $maxOrder = ServicePages::max('order_no');

        ServicePages::create([
            'short_title' => $request->short_title,
            'main_title' => $request->main_title,
            'image' => $imageName,
            'description' => $request->description,
            'order_no' => $maxOrder ? ($maxOrder + 1) : 1,
            'status' => $request->active ? 1 : 0,
        ]);

        AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'added new service page ' . $request->main_title,
        ]);

        return redirect()->route('service-pages.index')
            ->with('success', 'Service page added successfully');
    }

    public function edit($id)
    {
        $data = ServicePages::findOrFail($id);
        return view('backend.service_pages.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'short_title' => 'required|string|max:255',
            'main_title' => 'required|string|max:255',
            'service_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:4096',
            'description' => 'nullable|string',
        ]);

        $data = ServicePages::findOrFail($id);
        $data->short_title = $request->short_title;
        $data->main_title = $request->main_title;
        $data->description = $request->description;
        $data->status = $request->active ? 1 : 0;

        if ($request->hasFile('service_image')) {
            $image = $request->file('service_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/uploads/service_pages');
            if (!is_dir($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $image->move($destinationPath, $imageName);
            $data->image = $imageName;
        }

        $data->save();

        AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'updated service page ' . $request->main_title,
        ]);

        return redirect()->route('service-pages.index')
            ->with('success', 'Service page updated successfully');
    }

    public function destroy($id)
    {
        $data = ServicePages::findOrFail($id);
        DB::table('service_pages')->where('id', $id)->delete();

        AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'deleted service page ' . $data->main_title,
        ]);

        return redirect()->route('service-pages.index')
            ->with('success', 'Service page deleted successfully');
    }
}

