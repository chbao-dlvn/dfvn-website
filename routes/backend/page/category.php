<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\CategoryController;

Route::resource('category', CategoryController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
