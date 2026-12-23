<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Auth\LoginController;
//use Spatie\ResponseCache\Facades\ResponseCache;

$route = config('app.route-backend');

Route::redirect('/', "/$route/dashboard", 301);
Route::get('login', [LoginController::class, 'index'])
    ->name('login');

Route::post('post-login', [LoginController::class, 'postLogin'])->name('login.post');



Route::middleware(['auth', 'languageMiddleware'])->group(function () {
    //    flushCached();
    //    ResponseCache::clear();
    Route::resource('dashboard', DashboardController::class);
    includeRouteFiles(__DIR__ . '/page/');

    // Route::controller(App\Http\Controllers\Frontend\PostController::class)->group(function () {

    //     Route::get('{cateSlug}-{cateId}',  'listing')->name('listing')
    //         ->where(['cateSlug' => '[0-9a-zA-Z-]+', 'cateId' => '[0-9]+']);

    //     Route::get('{cateSlug}',  'index')->name('post')
    //         ->where(['cateSlug' => '[0-9a-zA-Z-]+']);

    //     Route::get('{cateSlug}-{cateId}/{postSlug}-{postId}', 'detail')->name('post_detail')
    //         ->where(['cateSlug' => '[0-9A-Za-z-]+', 'cateId' => '[0-9]+', 'postSlug' => '[0-9A-Za-z-]+', 'postId' => '[0-9]+']);


    //     //link chuyển hướng link cũ
    //     Route::get('vi-VN/{cateSlug}/{cateId}', 'redirect')->name('post_redirect')
    //         ->where(['cateSlug' => '[0-9A-Za-z-]+', 'cateId' => '[0-9]+']);

    //     Route::get('vi-VN/{cateSlug}/{postSlug}/{cateId}/{postId}', 'redirect')->name('post_redirect')
    //         ->where(['cateSlug' => '[0-9A-Za-z-]+', 'cateId' => '[0-9]+', 'postSlug' => '[0-9A-Za-z-]+', 'postId' => '[0-9]+']);
    // });
});
