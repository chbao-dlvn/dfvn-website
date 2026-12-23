<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\FundReportsController;

Route::resource('fund-reports', FundReportsController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
Route::get('/fund-reports/{id}/history/', [FundReportsController::class, 'history'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('fund-reports.history');
