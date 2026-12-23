<?php

use Illuminate\Support\Facades\Route;


Route::get('/clear', function (Request $request) {
    Artisan::call('optimize:clear');
    var_dump(new \DateTime());
    return "ok";
});