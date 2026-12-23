<?php

use Illuminate\Support\Facades\Route;


// Route::controller(App\Http\Controllers\Frontend\PostController::class)->group(function () {


//     Route::get('{cateSlug}-{cateId}',  'listing')->name('listing')
//         ->where(['cateSlug' => '[0-9a-zA-Z-]+', 'cateId' => '[0-9]+']);

//     Route::get('{cateSlug}',  'index')->name('post')
//         ->where(['cateSlug' => '[0-9a-zA-Z-]+']);

//     Route::get('{cateSlug}-{cateId}/{postSlug}-{postId}', 'detail')->name('post_detail')
//         ->where(['cateSlug' => '[0-9A-Za-z-]+', 'cateId' => '[0-9]+', 'postSlug' => '[0-9A-Za-z-]+', 'postId' => '[0-9]+']);

//     Route::get('view-file/{postId}',  'viewfile')->name('viewfile');

//     //link chuyển hướng link cũ
//     Route::get('vi-VN/{cateSlug}/{cateId}', 'redirect')->name('post_redirect')
//         ->where(['cateSlug' => '[0-9A-Za-z-]+', 'cateId' => '[0-9]+']);

//     Route::get('vi-VN/{cateSlug}/{postSlug}/{cateId}/{postId}', 'redirect')->name('post_redirect')
//         ->where(['cateSlug' => '[0-9A-Za-z-]+', 'cateId' => '[0-9]+', 'postSlug' => '[0-9A-Za-z-]+', 'postId' => '[0-9]+']);

//     Route::get('{cateSlug}/{postSlug}/{cateId}/{postId}', 'redirect')->name('post_redirect')
//         ->where(['cateSlug' => '[0-9A-Za-z-]+', 'cateId' => '[0-9]+', 'postSlug' => '[0-9A-Za-z-]+', 'postId' => '[0-9]+']);
// });
