<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'api.'.
use App\Http\Controllers\Api\RequestController;


Route::post('/request', [RequestController::class, 'postAction']);
Route::get('/request', [RequestController::class, 'getAction']);
