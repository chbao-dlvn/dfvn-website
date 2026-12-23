<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Lang;


Route::get('{about}', [App\Http\Controllers\Frontend\AboutController::class, 'index'])->name('about')
    ->where('about', Lang::get('routes.about'));

Route::get('{dfvn}', [App\Http\Controllers\Frontend\AboutController::class, 'dfvn'])->name('dfvn')
    ->where('dfvn', Lang::get('routes.dfvn'));

Route::get('{thanh_tuu}', [App\Http\Controllers\Frontend\AboutController::class, 'thanhTuu'])->name('thanh_tuu')
    ->where('thanh_tuu', Lang::get('routes.thanh_tuu'));

Route::get('{tap_doan}', [App\Http\Controllers\Frontend\AboutController::class, 'tapDoan'])->name('tap_doan')
    ->where('tap_doan', Lang::get('routes.tap_doan'));
