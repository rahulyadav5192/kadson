<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categories;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        $query = Categories::orderBy('order_no', 'ASC')
            ->select(
                'categories.id',
                'categories.name',
                'categories.image',
                'categories.status',
                'categories.order_no',
                'categories.show_category',
                'categories.show_in_menu',
                'categories.banner_image'
            );

        if ($request->has('status') && $request->status != '') {
            $query->where('categories.status', $request->status);
        }

        if ($request->has('brand') && $request->brand != '') {
            $query->where('categories.brand_id', $request->brand);
        }

        if ($request->has('limit') && $request->limit != '' && is_numeric($request->limit)) {
            $query->limit((int)$request->limit);
        }

        $categories = $query->get();

        $categories = $categories->map(function ($category) {
            if ($category->image) {
                $category->image = url('/uploads/categories/' . $category->image);
            }
            if ($category->banner_image) {
                $category->banner_image = url('/uploads/categories/' . $category->banner_image);
            }
            return $category;
        });

        return response()->json([
            'success' => true,
            'data' => $categories,
            'count' => $categories->count()
        ], 200);
    }
}

