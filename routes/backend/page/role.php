<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\RoleController;

Route::resource('roles', RoleController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
