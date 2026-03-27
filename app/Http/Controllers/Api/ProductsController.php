<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductItems;
use App\Models\ItemImages;
use DB;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductItems::orderBy('order_no', 'ASC')
            ->select(
                'product_items.id',
                'product_items.name',
                'product_items.image',
                'product_items.status',
                'product_items.order_no',
                'product_items.category_id',
                'product_items.heights',
                'product_items.base_material',
                'product_items.brand_id',
                'categories.name as category_name',
                'brands.name as brand_name'
            )
            ->leftJoin('categories', 'product_items.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'product_items.brand_id', '=', 'brands.id');

        if ($request->has('category') && $request->category != '') {
            $query->where('product_items.category_id', $request->category);
        }

        if ($request->has('brand') && $request->brand != '') {
            $query->where('product_items.brand_id', $request->brand);
        }

        if ($request->has('name') && $request->name != '') {
            $query->where('product_items.name', 'LIKE', '%' . $request->name . '%');
        }

        if ($request->has('limit') && $request->limit != '' && is_numeric($request->limit)) {
            $query->limit((int)$request->limit);
        }

        $productItems = $query->get();

        $productItems = $productItems->map(function ($item) {
            if ($item->image) {
                $item->image = url('/uploads/product_items/' . $item->image);
            }
            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => $productItems,
            'count' => $productItems->count()
        ], 200);
    }

    public function show($id)
{
    $productItem = ProductItems::select(
        'product_items.id',
        'product_items.name',
        'product_items.image',
        'product_items.description',
        'product_items.specification',
        'product_items.status',
        'product_items.order_no',
        'product_items.category_id',
        'product_items.heights',
        'product_items.base_material',
        'product_items.brand_id',
        'categories.name as category_name',
        'brands.name as brand_name'
    )
    ->leftJoin('categories', 'product_items.category_id', '=', 'categories.id')
    ->leftJoin('brands', 'product_items.brand_id', '=', 'brands.id')
    ->where('product_items.id', $id)
    ->first();
    
    if (!$productItem) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }
    
    if ($productItem->image) {
        $productItem->image = url('/uploads/product_items/' . $productItem->image);
    }
    
    $itemImages = ItemImages::select(
        'item_images.id',
        'item_images.name',
        'item_images.image',
        'item_images.product_image_small',
        'item_images.order_no'
    )
    ->where('item_images.item_id', $id)
    ->where('item_images.status', 1)
    ->orderBy('item_images.order_no', 'ASC')
    ->get();
    
    $itemImages = $itemImages->map(function ($image) {
        if ($image->image) {
            $image->image = url('/uploads/product_items/' . $image->image);
        }
        if ($image->product_image_small) {
            $image->product_image_small = url('/uploads/product_items/' . $image->product_image_small);
        }
        return $image;
    });
    
    $relatedProducts = ProductItems::select(
        'product_items.id',
        'product_items.name',
        'product_items.image',
        'product_items.status',
        'product_items.order_no',
        'product_items.category_id',
        'product_items.brand_id',
        'categories.name as category_name',
        'brands.name as brand_name'
    )
    ->leftJoin('categories', 'product_items.category_id', '=', 'categories.id')
    ->leftJoin('brands', 'product_items.brand_id', '=', 'brands.id')
    ->where('product_items.category_id', $productItem->category_id)
    ->where('product_items.id', '!=', $id)  // Changed from '<>' to '!='
    ->where('product_items.status', 1)
    ->orderBy('product_items.order_no', 'ASC')
    ->limit(5)
    ->get();
    
    $relatedProducts = $relatedProducts->map(function ($item) {
        if ($item->image) {
            $item->image = url('/uploads/product_items/' . $item->image);
        }
        return $item;
    });
    
    $productItem->images = $itemImages;
    $productItem->related_products = $relatedProducts;
    
    return response()->json([
        'success' => true,
        'data' => $productItem
    ], 200);
}
}

