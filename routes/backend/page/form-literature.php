<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\FormLiteratureController;

Route::resource('form-literature', FormLiteratureController::class)->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
Route::get('/form-literature/{id}/history/', [FormLiteratureController::class, 'history'])->middleware( ['auth', 'doNotCacheResponse', 'clearCache'])->name('form-literature.history');
