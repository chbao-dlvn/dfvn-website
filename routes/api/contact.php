<?php
use Illuminate\Support\Facades\Route;

Route::post('get-province-by-area', [\App\Http\Controllers\Api\ContactController::class, 'getProvinceAction'])->name('getProvince')->middleware( 'doNotCacheResponse');
Route::post('get-district-by-province', [\App\Http\Controllers\Api\ContactController::class, 'getDistrictAction'])->name('getDistrict')->middleware( 'doNotCacheResponse');
Route::post('get-data-quy', [\App\Http\Controllers\Api\ContactController::class, 'getDataQuy'])->name('get_data_quy')->middleware( 'doNotCacheResponse');

Route::post('submit-form-bmh', [\App\Http\Controllers\Api\ContactController::class, 'submitFormBmhAction'])->name('submitFormBmh')
    ->middleware( 'doNotCacheResponse','XssSanitizer');

Route::post('get-recommend', [\App\Http\Controllers\Api\ContactController::class, 'getRecommendAction'])->name('getRecommend')
    ->middleware( 'doNotCacheResponse','XssSanitizer');

Route::post('calculate-premium-anht', [\App\Http\Controllers\Api\ContactController::class, 'calculatePremiumAnhtAction'])->name('calculatePremiumAnht')
    ->middleware( 'doNotCacheResponse','XssSanitizer');
