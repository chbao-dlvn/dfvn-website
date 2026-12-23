<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\NewsController;
// Route::resource('news', NewsController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
// Route::get('/news/{id}/history/', [NewsController::class, 'history'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('news.history');
