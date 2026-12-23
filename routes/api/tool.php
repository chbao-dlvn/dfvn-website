<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// All route names are prefixed with 'api.'.
use App\Http\Controllers\Api\ToolController;


Route::post('/tool', [ToolController::class, 'indexAction'])->middleware( 'doNotCacheResponse');
//Route::post('/tool/token', [ToolController::class, 'tokenAction'])->middleware( 'doNotCacheResponse');
Route::post('/tool/info', [ToolController::class, 'infoAction'])->middleware( 'doNotCacheResponse');
Route::post('/tool/calculate-target-premium', [ToolController::class, 'calculateTargetPremiumAction'])->middleware( 'doNotCacheResponse');
Route::post('/tool/calculate-premium', [ToolController::class, 'calculatePremiumAction'])->middleware( 'doNotCacheResponse');
Route::post('/tool/calculate-illustration', [ToolController::class, 'calculateIllustrationAction'])->middleware( 'doNotCacheResponse');
