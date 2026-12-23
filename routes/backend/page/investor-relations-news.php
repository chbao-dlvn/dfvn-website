<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\InvestorRelationsNewsController;

Route::resource('dfvn-news', InvestorRelationsNewsController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
Route::get('/dfvn-news/{id}/history/', [InvestorRelationsNewsController::class, 'history'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('dfvn-news.history');
