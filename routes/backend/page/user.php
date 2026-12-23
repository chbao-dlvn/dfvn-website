<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\UserController;

Route::get('users/change-password', [UserController::class, 'changePassword'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('users.change-password');
Route::post('users/change-password', [UserController::class, 'updatePassword'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('users.update-password');
Route::resource('users', UserController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
