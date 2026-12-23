<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Api\FormCareerController;

Route::post('form-career', [FormCareerController::class, 'indexAction'])->middleware( 'doNotCacheResponse');

