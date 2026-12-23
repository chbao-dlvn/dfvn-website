<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\LeadController;

// Route::resource('leads', LeadController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
// Route::get('/leads/{id}/history/', [LeadController::class, 'history'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('leads.history');
