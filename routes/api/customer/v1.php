<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Customer\V1\AuthController;
use App\Http\Controllers\Api\Customer\V1\UserController;
use App\Http\Controllers\Api\Customer\V1\ProductController;
use App\Http\Controllers\Api\Customer\V1\BrandController;
use App\Http\Controllers\Api\Customer\V1\DashboardController;
use App\Http\Controllers\Api\Customer\V1\OrderController;
use App\Http\Controllers\Api\Customer\V1\DiscountController;
use App\Http\Controllers\Api\Customer\V1\OfferController;
use App\Http\Controllers\Api\Customer\V1\UserAddressController;
use App\Http\Controllers\Api\Customer\V1\CartController;
use App\Http\Controllers\Api\Customer\V1\CheckoutController;
use App\Http\Controllers\Api\Customer\V1\CategoryController;
use App\Http\Controllers\Api\Customer\V1\StaticController;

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

    Route::group(['middleware' => ['auth:api', 'checkstatus']], function () {
        Route::get('/profile', [UserController::class, 'profile']);
        Route::post('/profile', [UserController::class, 'updateProfile']);

        Route::get('/shop', [UserController::class, 'shop']);
        Route::post('/shop', [UserController::class, 'updateShop']);

        Route::post('/device-token', [UserController::class, 'deviceToken']);
        Route::post('/current-location', [UserController::class, 'updateCurrentLocation']);
        Route::post('/logout', [UserController::class, 'logout']);

        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/orders', [OrderController::class, 'index']);
        Route::get('/orders/{slug}', [OrderController::class, 'show']);
        Route::post('/orders', [OrderController::class, 'store']);

        Route::get('/brands', [BrandController::class, 'index']);
        Route::get('/brands/{slug}', [BrandController::class, 'show']);
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/{slug}', [CategoryController::class, 'show']);
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/products/{slug}', [ProductController::class, 'show']);
        Route::get('/offers', [OfferController::class, 'index']);

        Route::resource('addresses', UserAddressController::class);

        Route::resource('carts', CartController::class);

        Route::get('/discounts', [DiscountController::class, 'index']);
        Route::post('/discounts', [DiscountController::class, 'apply']);
        Route::delete('/discounts', [DiscountController::class, 'remove']);

        Route::get('/privacy-policy', [StaticController::class, 'privacyPolicy']);
        Route::get('/refund-policy', [StaticController::class, 'refundPolicy']);
        Route::get('/terms-and-conditions', [StaticController::class, 'termsAndConditions']);
        Route::get('/help-and-support', [StaticController::class, 'helpAndSupport']);
    });
});