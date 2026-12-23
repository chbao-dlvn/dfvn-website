<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\ProductController;

// Route::resource('products', ProductController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
// Route::get('/products/{id}/history/', [ProductController::class, 'history'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('products.history');
