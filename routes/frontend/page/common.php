<?php

use Illuminate\Support\Facades\Route;

Route::post('update-client', [App\Http\Controllers\Frontend\CommonController::class, 'updateClient'])->name('updateClient');
Route::post('set-session', [App\Http\Controllers\Frontend\CommonController::class, 'set'])->name('setSession');
Route::post('get-session', [App\Http\Controllers\Frontend\CommonController::class, 'get'])->name('getSession');
