<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\PermissionController;

Route::resource('permissions', PermissionController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
