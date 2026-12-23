<?php

use Illuminate\Support\Facades\Route;

Route::get('reset_captcha', function(){
    return captcha_src();
});
