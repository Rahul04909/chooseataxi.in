<?php

use App\Http\Controllers\Api\Partner\V2\AuthController;
use App\Http\Controllers\Api\Partner\V2\NotificationController;
use App\Http\Controllers\Api\Partner\V2\OfferCabController;
use App\Http\Controllers\Api\Partner\V2\OrderController;
use App\Http\Controllers\Api\Partner\V2\PaymentController;
use App\Http\Controllers\Api\Partner\V2\ProductController;
use App\Http\Controllers\Api\Partner\V2\StaticController;
use App\Http\Controllers\Api\Partner\V2\UserController;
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
// Route::group(['middleware' => ['auth:api']], function () {
//     Route::post('send-otp', [AuthController::class, 'sendOtp']);
//     Route::post('resend-otp', [AuthController::class, 'resendOtp']);
//     Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
// });
Route::group(['middleware' => ['cors', 'json.response']], function () {
    Route::group(['middleware' => ['guest']], function () {
        Route::post('send-otp', [AuthController::class, 'sendOtp']);
        Route::post('resend-otp', [AuthController::class, 'resendOtp']);
        Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
    });

    Route::group(['middleware' => ['auth:api', 'check.status']], function () {
        Route::post('user-send-otp', [AuthController::class, 'sendOtp']);
        Route::post('user-resend-otp', [AuthController::class, 'resendOtp']);
        Route::post('user-verify-otp', [AuthController::class, 'verifyOtp']);

        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{slug}', [UserController::class, 'show']);
        Route::delete('/users/{slug}', [UserController::class, 'destroy']);
        Route::post('/users-create', [UserController::class, 'create']);
        Route::post('/users-bank-account', [UserController::class, 'bankAccount']);
        Route::post('/users', [UserController::class, 'store']);
        Route::get('/profile', [UserController::class, 'profile']);
        Route::post('/profile', [UserController::class, 'updateProfile']);
        Route::get('/notification-preferences', [UserController::class, 'notificationPreferences']);
        Route::post('/notification-preferences', [UserController::class, 'updateNotificationPreferences']);
        Route::post('/device-token', [AuthController::class, 'deviceToken']);
        Route::get('/app-version', [AuthController::class, 'appVersion']);

        Route::post('/update-current-location', [UserController::class, 'updateCurrentLocation']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/dashboard', [UserController::class, 'dashboard']);
        Route::get('/cities', [OrderController::class, 'cities']);
        Route::get('/packages', [OrderController::class, 'packages']);
        Route::get('/bookings', [OrderController::class, 'index']);
        Route::post('/bookings', [OrderController::class, 'store']);
        Route::post('/bookings-customer', [OrderController::class, 'storeCustomer']);
        Route::get('/bookings/{slug}', [OrderController::class, 'show']);
        Route::delete('/bookings/{slug}', [OrderController::class, 'destroy']);
        Route::get('/bookings-create/{slug}', [OrderController::class, 'create']);
        Route::get('/bookings-create-customer', [OrderController::class, 'createCustomer']);
        Route::post('/bookings-search-customer', [OrderController::class, 'searchCustomer']);
        Route::get('/bookings-partner/{slug}', [OrderController::class, 'partnerIndex']);
        Route::post('/bookings-accept/{slug}', [OrderController::class, 'accept']);
        Route::post('/bookings-modify/{slug}', [OrderController::class, 'modify']);
        Route::post('/bookings-cancel/{slug}', [OrderController::class, 'cancel']);
        Route::get('/bookings-penalty/{slug}', [OrderController::class, 'penalty']);
        Route::post('/bookings-complete/{slug}', [OrderController::class, 'complete']);
        Route::post('/bookings-review/{slug}', [OrderController::class, 'review']);
        Route::post('/bookings-start/{slug}', [OrderController::class, 'tripStart']);
        Route::post('/bookings-end/{slug}', [OrderController::class, 'tripEnd']);

        Route::post('/bookings-offer-store', [OrderController::class, 'storeOffer']);
        Route::get('/bookings-offers', [OrderController::class, 'indexOffer']);

        Route::get('/bookings-chat-messages', [OrderController::class, 'chatMessages']);
        Route::post('/bookings-chat-messages', [OrderController::class, 'chatSave']);
        Route::put('/bookings-chat-messages/{messageId}/read', [OrderController::class, 'chatRead']);
        Route::get('/chat-listing', [OrderController::class, 'chatListing']);

        // Route::get('/transactions', [PaymentController::class, 'transactions']);

        Route::get('/subscriptions', [PaymentController::class, 'plans']);

        Route::get('/subscriptions/active', [PaymentController::class, 'active']);
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::get('/payments', [PaymentController::class, 'index']);
        Route::post('/payments', [PaymentController::class, 'store']);
        Route::post('/payments-update', [PaymentController::class, 'update']);
        Route::post('/payments-redeem', [PaymentController::class, 'redeem']);
        Route::get('/bank-account', [PaymentController::class, 'bankAccountDetails']);
        Route::post('/bank-account', [PaymentController::class, 'bankAccount']);

        Route::resource('vehicles', ProductController::class);
        Route::resource('offer-cabs', OfferCabController::class);

        Route::get('/penalty-policy', [StaticController::class, 'penaltyPolicy']);
        Route::get('/privacy-policy', [StaticController::class, 'privacyPolicy']);
        Route::get('/rewards-policy', [StaticController::class, 'rewardsPolicy']);
        Route::get('/refund-policy', [StaticController::class, 'refundPolicy']);
        Route::get('/terms-and-conditions', [StaticController::class, 'termsAndConditions']);
        Route::get('/support', [StaticController::class, 'helpAndSupport']);
        Route::get('/terms-of-booking', [StaticController::class, 'termsOfBooking']);
        Route::get('/app-info', [StaticController::class, 'appInfo']);
        Route::get('/invite-a-friend', [StaticController::class, 'inviteAFriend']);
    });
});
