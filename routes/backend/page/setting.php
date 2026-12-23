<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\SettingController;

Route::get('setting/global', [SettingController::class, 'globalAction'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('setting.global');
Route::post('setting/global', [SettingController::class, 'globalAction'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('setting.global');

Route::resource('setting', SettingController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);

