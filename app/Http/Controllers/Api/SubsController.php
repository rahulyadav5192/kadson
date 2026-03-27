<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactUs;
use Illuminate\Support\Facades\Validator;
use DB;

class SubsController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'brand_id' => 'required|string|max:255',
            'email' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $contactUs = DB::table('subscribers')->updateOrInsert(
            ['email' => $request->email, 'brand_id' => $request->brand_id],
            [
                'email' => $request->email,
                'brand_id' => $request->brand_id,
                'status' => 0
            ]
        );
        return response()->json([
            'success' => true,
            'message' => 'Email subscribed successfully',
        ], 201);
    }
}

