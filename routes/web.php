<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Config;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*
 * Backend Routes
 *
 * These routes can only be accessed by users with type `admin`
 */

//Route::get('/storage/{foldername}/{filename}', [App\Http\Controllers\Backend\FileController::class, 'getFile'])->where('filename', '^[^/]+$');

Route::group(['prefix' =>  config('app.route-backend'), 'as' => 'admin.'], function () {
    Auth::routes();
    includeRouteFiles(__DIR__.'/backend/');
});


Route::group([
    'prefix' => Config::get('app.locale_prefix'),
    'as' => 'frontend.'
], function () {
    includeRouteFiles(__DIR__.'/frontend/');
});


