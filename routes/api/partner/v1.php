<?php

use App\Http\Controllers\Api\Partner\V1\AuthController;
use App\Http\Controllers\Api\Partner\V1\OfferCabController;
use App\Http\Controllers\Api\Partner\V1\OrderController;
use App\Http\Controllers\Api\Partner\V1\PaymentController;
use App\Http\Controllers\Api\Partner\V1\ProductController;
use App\Http\Controllers\Api\Partner\V1\StaticController;
use App\Http\Controllers\Api\Partner\V1\UserController;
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

Route::group(['middleware' => ['cors', 'json.response']], function () {
    Route::group(['middleware' => ['guest']], function () {
        Route::post('send-otp', [AuthController::class, 'sendOtp']);
        Route::post('resend-otp', [AuthController::class, 'resendOtp']);
        Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
    });

    Route::group(['middleware' => ['auth:api', 'check.status']], function () {

        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{slug}', [UserController::class, 'show']);
        Route::delete('/users/{slug}', [UserController::class, 'destroy']);
        Route::post('/users-create', [UserController::class, 'create']);
        Route::post('/users-bank-account', [UserController::class, 'bankAccount']);
        Route::post('/users', [UserController::class, 'store']);
        Route::get('/profile', [UserController::class, 'profile']);
        Route::post('/profile', [UserController::class, 'updateProfile']);
        Route::post('/device-token', [AuthController::class, 'deviceToken']);
        Route::get('/app-version', [AuthController::class, 'appVersion']);

        Route::post('/update-current-location', [UserController::class, 'updateCurrentLocation']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::post('/dashboard', [UserController::class, 'dashboard']);
        Route::get('/bookings', [OrderController::class, 'index']);
        Route::post('/bookings', [OrderController::class, 'store']);
        Route::get('/bookings/{slug}', [OrderController::class, 'show']);
        Route::delete('/bookings/{slug}', [OrderController::class, 'destroy']);
        Route::get('/bookings-create/{slug}', [OrderController::class, 'create']);
        Route::get('/bookings-partner/{slug}', [OrderController::class, 'partnerIndex']);
        Route::post('/bookings-accept/{slug}', [OrderController::class, 'accept']);
        Route::post('/bookings-modify/{slug}', [OrderController::class, 'modify']);
        Route::post('/bookings-cancel/{slug}', [OrderController::class, 'cancel']);
        Route::post('/bookings-penalty/{slug}', [OrderController::class, 'penalty']);
        Route::post('/bookings-complete/{slug}', [OrderController::class, 'complete']);

        // Route::get('/transactions', [PaymentController::class, 'transactions']);

        Route::get('/plans', [PaymentController::class, 'plans']);
        Route::get('/payments', [PaymentController::class, 'index']);
        Route::post('/payments', [PaymentController::class, 'store']);
        Route::post('/payments-update', [PaymentController::class, 'update']);
        Route::post('/payments-redeem', [PaymentController::class, 'redeem']);
        Route::get('/bank-account', [PaymentController::class, 'bankAccountDetails']);
        Route::post('/bank-account', [PaymentController::class, 'bankAccount']);

        Route::resource('cars', ProductController::class);
        Route::resource('offer-cabs', OfferCabController::class);

        Route::get('/penalty-policy', [StaticController::class, 'penaltyPolicy']);
        Route::get('/privacy-policy', [StaticController::class, 'privacyPolicy']);
        Route::get('/rewards-policy', [StaticController::class, 'rewardsPolicy']);
        Route::get('/refund-policy', [StaticController::class, 'refundPolicy']);
        Route::get('/terms-and-conditions', [StaticController::class, 'termsAndConditions']);
        Route::get('/support', [StaticController::class, 'helpAndSupport']);
        Route::get('/terms-of-booking', [StaticController::class, 'termsOfBooking']);

    });
});
