<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\ContactUsController;

Route::resource('contact-us', ContactUsController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
