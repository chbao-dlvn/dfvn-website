<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// All route names are prefixed with 'api.'.
use App\Http\Controllers\Api\TestController;


Route::post('/test', [TestController::class, 'indexAction']);
Route::get('/test', function (Request $request) {
    return response()->json([
        'token' => csrf_token()
    ]);
});
