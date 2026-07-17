<?php

use App\Http\Controllers\Api\External\V1\OrderController;

Route::group(['prefix' => 'bookings'], function () {
    Route::post('/search', [OrderController::class, 'index']);
    Route::post('/store', [OrderController::class, 'store']);
    Route::post('/show', [OrderController::class, 'show']);
    Route::post('/cancel', [OrderController::class, 'cancel']);
});