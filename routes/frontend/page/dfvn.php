<?php

use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\DFVNController;

Route::controller(DFVNController::class)->group(function () {

    Route::get('{dfvn_quy}', 'index')->name('dfvn_quy')
    ->where('dfvn_quy', Lang::get('routes.dfvn_quy'));

});


