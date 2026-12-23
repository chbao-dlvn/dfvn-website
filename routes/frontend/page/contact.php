<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Lang;


Route::get('{contact}', [App\Http\Controllers\Frontend\ContactController::class, 'index'])->name('contact')
    ->where('contact', Lang::get('routes.contact'));


Route::post('{contact}', [App\Http\Controllers\Frontend\ContactController::class, 'addContact'])->name('addContact')
    ->where('contact', Lang::get('routes.contact'));
