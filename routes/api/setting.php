<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SettingController;

Route::patch('setting/update', [SettingController::class, 'update'])->name('setting.update')->middleware( 'doNotCacheResponse');
Route::post('setting/layout', [SettingController::class, 'layout'])->name('setting.layout')->middleware( 'doNotCacheResponse');
