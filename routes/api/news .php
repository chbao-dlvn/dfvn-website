<?php
use Illuminate\Support\Facades\Route;

Route::post('/news/home', [\App\Http\Controllers\Api\NewsController::class, 'homeAction'])->name('home')->middleware( 'doNotCacheResponse');
Route::post('/news/product', [\App\Http\Controllers\Api\NewsController::class, 'productAction'])->name('product')->middleware( 'doNotCacheResponse');
