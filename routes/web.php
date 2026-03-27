<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

Auth::routes();

Route::group([
    'domain' => 'blog.' . config('multisite.host'),
    'as' => 'blog.',
    'middleware' => 'site:blog'
], function () {
    Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');
});


use Illuminate\Support\Facades\Mail;



Route::get('/home', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index']);
Route::get('/about', [App\Http\Controllers\Frontend\HomeController::class, 'aboutUs'])->name('about');
Route::get('/privacy-policy', [App\Http\Controllers\Frontend\HomeController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('/contact', function () {
    return view('frontend.contact_page');
})->name('contact');
Route::get('/contact-us', [App\Http\Controllers\Frontend\HomeController::class, 'contactus'])->name('contactus');
Route::post('/contact-us/submit', [App\Http\Controllers\Frontend\HomeController::class, 'submitContactUs'])->name('contact.submit');

if (app()->environment('local')) {
Route::get('/smtp-test', function () {
    Mail::raw('Gmail SMTP is working!', function ($message) {
        $message->to('ryadav20179@gmail.com');
        $message->subject('SMTP Success Test');
    });

    return 'Test mail sent';
});

// Clear caches (config, route, view, application, compiled views, cache data, sessions)
Route::redirect('/clear-all-cache', '/clear', 302);
Route::get('/clear', function () {
    // Clear Cache::remember and all cache store data
    Cache::flush();

    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    // Manually clear cached files in storage/framework/*
    try {
        $viewPath    = storage_path('framework/views');
        $cachePath   = storage_path('framework/cache/data');
        $sessionPath = storage_path('framework/sessions');

        $before = [
            'views'    => File::isDirectory($viewPath) ? count(File::allFiles($viewPath)) : 0,
            'cache'    => File::isDirectory($cachePath) ? count(File::allFiles($cachePath)) : 0,
            'sessions' => File::isDirectory($sessionPath) ? count(File::allFiles($sessionPath)) : 0,
        ];

        if (File::isDirectory($viewPath)) {
            File::cleanDirectory($viewPath);
        }

        if (File::isDirectory($cachePath)) {
            File::cleanDirectory($cachePath);
        }

        if (File::isDirectory($sessionPath)) {
            File::cleanDirectory($sessionPath);
        }

        $after = [
            'views'    => File::isDirectory($viewPath) ? count(File::allFiles($viewPath)) : 0,
            'cache'    => File::isDirectory($cachePath) ? count(File::allFiles($cachePath)) : 0,
            'sessions' => File::isDirectory($sessionPath) ? count(File::allFiles($sessionPath)) : 0,
        ];

        // Log as error so it appears even with high LOG_LEVEL
        Log::error('Clear route: framework directory cleanup summary', [
            'before' => $before,
            'after'  => $after,
        ]);
    } catch (\Throwable $e) {
        Log::error('Clear route: failed to clean framework directories', [
            'error' => $e->getMessage(),
            'file'  => $e->getFile(),
            'line'  => $e->getLine(),
        ]);
    }

    $opcacheReset = null;
    if (function_exists('opcache_reset')) {
        try {
            $opcacheReset = opcache_reset();
        } catch (\Throwable $e) {
            $opcacheReset = false;
            Log::error('Clear route: opcache reset failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    $indexView = resource_path('views/frontend/index.blade.php');
    $servicesView = resource_path('views/frontend/services.blade.php');

    return response()->json([
        'success' => true,
        'message' => 'Application caches cleared successfully.',
        'opcache_reset' => $opcacheReset,
        'server_time' => now()->toDateTimeString(),
        'view_files' => [
            'index_exists' => File::exists($indexView),
            'index_mtime' => File::exists($indexView) ? date('Y-m-d H:i:s', File::lastModified($indexView)) : null,
            'services_exists' => File::exists($servicesView),
            'services_mtime' => File::exists($servicesView) ? date('Y-m-d H:i:s', File::lastModified($servicesView)) : null,
        ],
        'framework_cleanup' => [
            'views_path'    => storage_path('framework/views'),
            'cache_path'    => storage_path('framework/cache/data'),
            'sessions_path' => storage_path('framework/sessions'),
        ],
    ]);
})->name('clear.caches');

Route::get('/test-email', function() {
    try {
        \Illuminate\Support\Facades\Mail::raw('Test email from localhost - Sun Group', function($message) {
            $message->from(config('mail.from.address'), config('mail.from.name'));
            $message->to('ryadav20179@gmail.com')->subject('Test Email - Localhost');
        });
        return 'Email sent successfully! Check vidhi@toshalinfotech.com';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});
}

// Static frontend template pages served as Blade views
Route::redirect('/index.html', '/', 301);
Route::redirect('/about.html', '/about', 301);
Route::redirect('/contact.html', '/contact', 301);
Route::redirect('/services.html', '/services', 301);
Route::redirect('/blog.html', '/blog', 301);
Route::redirect('/prodlist.html', '/products', 301);
Route::redirect('/proddetail.html', '/products', 301);
Route::redirect('/uniforms.html', '/uniforms', 301);
Route::redirect('/cart.html', '/cart', 301);

// Friendly non-html routes for shared links
Route::get('/services', function () {
    return view('frontend.services');
});
Route::get('/blog', [App\Http\Controllers\Frontend\HomeController::class, 'blogListing'])->name('blog.list');
Route::get('/blog-category/{slug}', [App\Http\Controllers\Frontend\BlogsController::class, 'ShowCategoryWiseBlogs'])->name('blog.category');
Route::get('/blog/{slug}', [App\Http\Controllers\Frontend\BlogsController::class, 'details'])->name('blog.detail');
Route::get('/products', [App\Http\Controllers\Frontend\HomeController::class, 'productsListing'])->name('products.list');
Route::get('/catalogues', [App\Http\Controllers\Frontend\HomeController::class, 'cataloguesListing'])->name('catalogues.list');
Route::redirect('/prodlist', '/products', 301);
Route::get('/product/{slug}', [App\Http\Controllers\Frontend\HomeController::class, 'productDetail'])->name('product.detail');
Route::redirect('/product', '/products', 301);
Route::redirect('/proddetail', '/products', 301);
Route::get('/uniforms', function () {
    return view('frontend.uniforms');
});
Route::get('/cart', [App\Http\Controllers\Frontend\HomeController::class, 'cart'])->name('cart.index');
Route::post('/cart/add', [App\Http\Controllers\Frontend\HomeController::class, 'addToEnquiryCart'])->name('cart.add');
Route::post('/cart/update', [App\Http\Controllers\Frontend\HomeController::class, 'updateEnquiryCart'])->name('cart.update');
Route::post('/cart/remove/{productId}', [App\Http\Controllers\Frontend\HomeController::class, 'removeEnquiryCartItem'])->name('cart.remove');
Route::post('/cart/clear', [App\Http\Controllers\Frontend\HomeController::class, 'clearEnquiryCart'])->name('cart.clear');
Route::post('/cart/submit-enquiry', [App\Http\Controllers\Frontend\HomeController::class, 'submitCartEnquiry'])->name('cart.submitEnquiry');

