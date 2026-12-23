<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\InformationDisclosureController;

Route::resource('information-disclosure', InformationDisclosureController::class)->middleware(['auth', 'doNotCacheResponse', 'clearCache']);
Route::get('/information-disclosure/{id}/history/', [InformationDisclosureController::class, 'history'])->middleware(['auth', 'doNotCacheResponse', 'clearCache'])->name('information-disclosure.history');
Route::post('information-disclosure/change-lang', [InformationDisclosureController::class, 'changeLang'])->name('information-disclosure.change-lang');
