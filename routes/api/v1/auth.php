<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('/v1/auth')
    ->middleware(['api_log', 'throttle:api-auth'])
    ->controller(AuthController::class)
    ->group(function (): void {
        Route::post('login', 'login')->name('auth.login');
        Route::post('refresh', 'refresh')->name('auth.refresh');
        Route::post('logout', 'logout')->middleware('auth.api')->name('auth.logout');
    });
