<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\SlideController;

 Route::resource('slide', SlideController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
