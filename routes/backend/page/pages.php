<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\PageController;

Route::resource("pages", PageController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
Route::get('/pages/{id}/history/', [PageController::class, 'history'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('pages.history');


