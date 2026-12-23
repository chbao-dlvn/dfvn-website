<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\MediaController;

 Route::get('media', [MediaController::class, 'index'])->name('media')->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);
 Route::group(['prefix' => 'media-filemanager', 'middleware' => ['web', 'auth']], function () {
     \UniSharp\LaravelFilemanager\Lfm::routes();
 });
