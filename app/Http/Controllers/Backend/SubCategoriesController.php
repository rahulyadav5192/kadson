<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AdminActivities;
use App\Models\Categories;
use App\Models\SubCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubCategoriesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:categories-list|categories-create|categories-edit|categories-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:categories-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:categories-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:categories-delete', ['only' => ['destroy']]);
        date_default_timezone_set('Asia/Dubai');
    }

    public function index()
    {
        $data = SubCategories::select(
            'sub_categories.id',
            'sub_categories.name',
            'sub_categories.status',
            'sub_categories.order_no',
            'categories.name as category_name'
        )
            ->leftJoin('categories', 'categories.id', '=', 'sub_categories.category_id')
            ->orderBy('sub_categories.order_no', 'ASC')
            ->get();

        return view('backend.sub_categories.index', compact('data'));
    }

    public function create()
    {
        $categories = Categories::where('status', 1)->orderBy('name', 'ASC')->pluck('name', 'id')->toArray();

        return view('backend.sub_categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
        ]);

        SubCategories::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'order_no' => 1,
            'status' => $request->active ? 1 : 0,
        ]);

        AdminActivities::create([
            'user_id' => Auth::id(),
            'activity' => 'added new sub category ' . $request->name,
        ]);

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub category added successfully');
    }

    public function edit($id)
    {
        $data = SubCategories::findOrFail($id);
        $categories = Categories::where('status', 1)->orderBy('name', 'ASC')->pluck('name', 'id')->toArray();

        return view('backend.sub_categories.edit', compact('data', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
        ]);

        $data = SubCategories::findOrFail($id);
        $data->category_id = $request->category_id;
        $data->name = $request->name;
        $data->status = $request->active ? 1 : 0;
        $data->save();

        AdminActivities::create([
            'user_id' => Auth::id(),
            'activity' => 'updated details of sub category ' . $request->name,
        ]);

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub category updated successfully');
    }

    public function destroy($id)
    {
        $data = SubCategories::findOrFail($id);
        $name = $data->name;
        $data->delete();

        AdminActivities::create([
            'user_id' => Auth::id(),
            'activity' => 'deleted sub category ' . $name,
        ]);

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub category deleted successfully');
    }
}

