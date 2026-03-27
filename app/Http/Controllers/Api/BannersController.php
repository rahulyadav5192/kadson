<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banners;
use App\Models\Brands;

class BannersController extends Controller
{
    /**
     * Get banners filtered by brand_id
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = Banners::orderBy('order_no', 'ASC')
            ->select(
                'banners.id',
                'banners.title',
                'banners.description',
                'banners.image',
                'banners.status',
                'banners.order_no',
                'banners.is_button',
                'banners.button_name',
                'banners.button_link',
                'banners.brand_id',
                'brands.name as brand_name'
            )
            ->leftJoin('brands', 'banners.brand_id', '=', 'brands.id')
            ->where('banners.status', 1); // Only active banners

        // Filter by brand_id if provided
        if ($request->has('brand_id') && $request->brand_id != '') {
            $query->where('banners.brand_id', $request->brand_id);
        }

        // Optional limit
        if ($request->has('limit') && $request->limit != '' && is_numeric($request->limit)) {
            $query->limit((int)$request->limit);
        }

        $banners = $query->get();

        // Map images to full URLs
        $banners = $banners->map(function ($banner) {
            if ($banner->image) {
                $banner->image = url('/uploads/banners/' . $banner->image);
            }
            return $banner;
        });

        return response()->json([
            'success' => true,
            'data' => $banners,
            'count' => $banners->count()
        ], 200);
    }
}

