<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::group(['prefix' => 'customer/v1'], function () {
    include 'api/customer/v1.php';
});

Route::group(['prefix' => 'customer/v2'], function () {
    include 'api/customer/v2.php';
});


Route::group(['prefix' => 'external/v1'], function () {
    include 'api/external/v1.php';
});

Route::group(['prefix' => 'partner/v1'], function () {
    include 'api/partner/v1.php';
});

Route::group(['prefix' => 'partner/v2'], function () {
    include 'api/partner/v2.php';
});