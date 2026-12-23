<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\ContactPotentialController;

Route::resource('contact', ContactController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
Route::resource('contact-potential', ContactPotentialController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
