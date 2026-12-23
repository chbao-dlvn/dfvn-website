<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\FormCareerController;

Route::resource('form-career', FormCareerController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
