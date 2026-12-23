<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\QuysController;
use App\Http\Controllers\Backend\QuyDataController;

// Route::resource('quy', QuysController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
// Route::get('/quy/{id}/history/', [QuysController::class, 'history'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('quy.history');

// Route::resource('quy-value', QuyDataController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
// Route::get('/quy-value/{id}/history/', [QuyDataController::class, 'history'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('quy-value.history');
