<?php

use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
use App\Http\Controllers\Backend\FundDocumentController;

Route::resource('fund-document', FundDocumentController::class);
Route::post('fund-document/change-lang', [FundDocumentController::class, 'changeLang'])->name('fund-document.change-lang');
Route::prefix('fund-document')->group(function () {
    Route::get('{id}/history', [FundDocumentController::class, 'history'])->name('fund-document.history')
        ->where('id', '[0-9]+');
});

