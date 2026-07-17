<?php

use App\Http\Controllers\Www\AccountController;
use App\Http\Controllers\Www\AuthController;
use App\Http\Controllers\Www\OrderController;
use Illuminate\Support\Facades\Route;

Route::post('/subscriber', [AccountController::class, 'subscriber'])->name('www.account.subscriber');

Route::group(['middleware' => ['guest']], function () {
    Route::post('/sign-in', [AuthController::class, 'authenticate'])->name('www.login');

    Route::post('/sign-up', [AuthController::class, 'store'])->name('www.register');

    Route::post('/forgot-password', [AuthController::class, 'passwordResetLink'])->name('www.forgot-password');

    Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])->name('www.reset-password');
    Route::post('/reset-password', [AuthController::class, 'setNewPassword'])->name('www.set-new-password');

});
Route::post('/orders', [OrderController::class, 'store']);
Route::post('/orders-response-razorpay', [OrderController::class, 'responseRazorPay'])->name('www.orders.response-razorpay');

Route::post('/orders-webhook-razorpay', [OrderController::class, 'webhookRazorPay']);

Route::post('/order-verify-otp', [OrderController::class, 'verifyOtp'])->name('www.orders.verify-otp');
Route::get('/profile', [AccountController::class, 'profile'])->name('www.profile');
Route::group(['middleware' => ['auth', 'role:user']], function () {

    Route::get('/dashboard', [AccountController::class, 'dashboard'])->name('www.dashboard');

    Route::get('/orders', [OrderController::class, 'index'])->name('www.orders.index');
    Route::get('/orders/{slug}', [OrderController::class, 'show'])->name('www.orders.show');
    Route::get('/thank-you-for-placing-order/{slug}', [OrderController::class, 'placed'])->name('www.orders.placed');

    Route::get('/profile', [AccountController::class, 'profile'])->name('www.profile');
    Route::post('/profile', [AccountController::class, 'store']);

    Route::get('/change-password', [AccountController::class, 'changePassword'])->name('www.change-password');
    Route::post('/change-password', [AccountController::class, 'storePassword']);

    Route::post('/logout', [AccountController::class, 'logout'])->name('www.logout');
});
