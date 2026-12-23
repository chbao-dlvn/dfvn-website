<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Api\SearchController;

Route::post('search', [SearchController::class, 'indexAction'])->middleware( 'doNotCacheResponse');
Route::get('recommend-keyword', [SearchController::class, 'recommendKeyword'])->middleware( 'doNotCacheResponse');
