<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


// Route::get('courses', 'APIController@courses');

// //blog post
// Route::get('/get-blogs', [BlogsController::class, 'getBlogs']);
// Route::post('/blog-detail', [BlogsController::class, 'blogDetails']);



// // get all courses
// Route::get('/get-all-courses', [HomeController::class, 'getAllCourses']);


// // get all course categories
// Route::get('/course-categories', [HomeController::class, 'getCourseCategories']);

// Products API
Route::get('/products', [App\Http\Controllers\Api\ProductsController::class, 'index']);
Route::get('/products/{id}', [App\Http\Controllers\Api\ProductsController::class, 'show']);

// Categories API
Route::get('/categories', [App\Http\Controllers\Api\CategoriesController::class, 'index']);

// Banners API
Route::get('/banners', [App\Http\Controllers\Api\BannersController::class, 'index']);

// Contact Us API
Route::post('/contact-us', [App\Http\Controllers\Api\ContactUsController::class, 'store']);
Route::post('/subscribe', [App\Http\Controllers\Api\SubsController::class, 'store']);
