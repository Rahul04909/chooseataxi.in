<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Www\HomeController;
use App\Http\Controllers\Www\AuthController;
use App\Http\Controllers\Www\AccountController;
use App\Http\Controllers\Www\CollectionController;
use App\Http\Controllers\Www\BrandController;
use App\Http\Controllers\Www\ProductController;
use App\Http\Controllers\Www\PackageController;
use App\Http\Controllers\Www\SupportController;
use App\Http\Controllers\Www\DiscountController;
use App\Http\Controllers\Www\OrderController;
use App\Http\Controllers\Www\StaticController;
use App\Http\Controllers\Www\AddressController;
use App\Http\Controllers\Www\CartController;
use App\Http\Controllers\Www\WishlistController;

// use Artisan;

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
Route::get('/', [HomeController::class, 'index'])->name('www.home');

Route::get('/products', [ProductController::class, 'index'])->name('www.products.index');
Route::get('/search/{slug?}', [ProductController::class, 'search'])->name('www.products.search');

Route::get('/products/{slug}', [ProductController::class, 'show'])->name('www.products.show');

Route::get('/destinations', [PackageController::class, 'index'])->name('www.packages.index');
Route::get('/destinations/{slug?}', [ProductController::class, 'search'])->name('www.packages.show');

Route::get('/careers', [SupportController::class, 'careers'])->name('www.support.careers');

Route::get('/contact-us', [SupportController::class, 'contactUs'])->name('www.support.contact-us');
Route::post('/contact-us', [SupportController::class, 'store']);

Route::get('/thankyou', [SupportController::class, 'thankyou'])->name('www.support.thankyou');

Route::get('/about-us', [StaticController::class, 'aboutUs'])->name('www.static.about-us');

Route::get('/refund-policy', [StaticController::class, 'refundPolicy'])->name('www.static.refund-policy');
Route::get('/booking-policy', [StaticController::class, 'bookingPolicy'])->name('www.static.booking-policy');

Route::get('/privacy-policy', [StaticController::class, 'privacyPolicy'])->name('www.static.privacy-policy');
Route::get('/terms-and-conditions', [StaticController::class, 'termsAndConditions'])->name('www.static.terms-and-conditions');

Route::post('/subscriber', [AccountController::class, 'subscriber'])->name('www.account.subscriber');

Route::get('/our-services', [CollectionController::class, 'index'])->name('www.collections.index');

Route::post('/subscriber', [AccountController::class, 'subscriber'])->name('www.account.subscriber');

Route::group(['middleware' => ['guest']], function () {
    Route::post('/sign-in', [AuthController::class, 'authenticate'])->name('www.login');
    Route::post('/send-otp', [AuthController::class, 'sendOtp'])->name('www.send-otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('www.verify-otp');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('www.resend-otp');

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
Route::match(array('GET', 'POST'), '/whatsapp-webhook', [EnquiryController::class, 'whatsappWebhook']);
Route::group(['middleware' => ['auth', 'role:user']], function () {

    Route::get('/dashboard', [AccountController::class, 'dashboard'])->name('www.dashboard');

    Route::get('/orders', [OrderController::class, 'index'])->name('www.orders.index');
    Route::get('/orders/{slug}', [OrderController::class, 'show'])->name('www.orders.show');
    Route::get('/thank-you-for-booking/{slug}', [OrderController::class, 'placed'])->name('www.orders.placed');

    Route::get('/profile', [AccountController::class, 'profile'])->name('www.profile');
    Route::post('/profile', [AccountController::class, 'store']);

    Route::get('/change-password', [AccountController::class, 'changePassword'])->name('www.change-password');
    Route::post('/change-password', [AccountController::class, 'storePassword']);

    Route::post('/logout', [AccountController::class, 'logout'])->name('www.logout');
});

// //Clear Cache facade value:
// Route::get('/clear-cache', function() {
//     $exitCode = Artisan::call('cache:clear');
//     return '<h1>Cache facade value cleared</h1>';
// });

// //Reoptimized class loader:
// Route::get('/optimize', function() {
//     $exitCode = Artisan::call('optimize');
//     return '<h1>Reoptimized class loader</h1>';
// });

// //Route cache:
// Route::get('/route-cache', function() {
//     $exitCode = Artisan::call('route:cache');
//     return '<h1>Routes cached</h1>';
// });

// //Clear Route cache:
// Route::get('/route-clear', function() {
//     $exitCode = Artisan::call('route:clear');
//     return '<h1>Route cache cleared</h1>';
// });

// //Clear View cache:
// Route::get('/view-clear', function() {
//     $exitCode = Artisan::call('view:clear');
//     return '<h1>View cache cleared</h1>';
// });

// //Clear Config cache:
// Route::get('/config-cache', function() {
//     $exitCode = Artisan::call('config:cache');
//     return '<h1>Clear Config cleared</h1>';
// });



Route::get('/{slug}', [CollectionController::class, 'show'])->name('www.collections.show');
