<?php

use App\Http\Controllers\Admin\AbandonedCartController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ApiCityController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\CollectionController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\FixedPriceController;
use App\Http\Controllers\Admin\FrequentlyAskedQuestionController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\LocalPackageController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\MediaCentreController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductInventoryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\RouteFareController;
use App\Http\Controllers\Admin\SearchCabController;
use App\Http\Controllers\Admin\SendMessageController;
use App\Http\Controllers\Admin\ServiceCityController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TourPackageController;
use App\Http\Controllers\Admin\TypeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\YoutubeVideoController;
use Illuminate\Support\Facades\Route;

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

Route::group(['middleware' => ['guest']], function () {

    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticate');

    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store']);

    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'passwordResetLink']);

    Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])->name('reset-password');
    Route::post('/reset-password', [AuthController::class, 'setNewPassword'])->name('set-new-password');
});

Route::get('/verify-email', [AuthController::class, 'verifyEmail'])->name('verify-email');

Route::group(['middleware' => ['auth', 'role:admin']], function () {
    // account
    Route::get('/dashboard', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::post('/profile', [AccountController::class, 'store']);
    Route::post('/editor-image', [AccountController::class, 'editorImageStore'])->name('editor-image');
    Route::get('/change-password', [AccountController::class, 'changePassword'])->name('change-password');
    Route::post('/change-password', [AccountController::class, 'storePassword']);
    Route::get('/need-help', [AccountController::class, 'needHelp'])->name('need-help');
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
    // end account

    Route::get('/website-info', [AccountController::class, 'websiteInfo'])->name('website-info');
    Route::post('/website-info', [AccountController::class, 'storeWebsiteInfo']);

    Route::post('/editor-image-upload', [AccountController::class, 'editorImageUpload'])->name('editor-image-upload');

    Route::post('/media', [AccountController::class, 'media'])->name('media.name');

    Route::get('/sms-send', [SmsController::class, 'create'])->name('sms-send');
    Route::post('/sms-send', [SmsController::class, 'store']);

    Route::get('/push-notifications', [PushNotificationController::class, 'create'])->name('push-notifications');
    Route::post('/push-notifications', [PushNotificationController::class, 'store']);
    Route::post('/send-push-notifications', [PushNotificationController::class, 'sendMessages'])->name('send-push-notifications');

    // products
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/status', [ProductController::class, 'updateStatus']);
    Route::get('/products/{slug}/create', [ProductController::class, 'variantCreate'])->name('products.variants.create');
    Route::get('/products/{id}/edit/{variantId}', [ProductController::class, 'variantEdit'])->name('products.variants.edit');
    Route::post('/products-variant-store/{slug}', [ProductController::class, 'variantStore'])->name('products.variants.store');
    // Route::post('/products-export', [ProductController::class, 'export'])->name('products.export');
    // Route::post('/products-import', [ProductController::class, 'import'])->name('products.import');
    Route::post('/products-action', [ProductController::class, 'action'])->name('products.action');
    Route::post('/products-media', [ProductController::class, 'media'])->name('products.media');
    Route::get('/products-sorting', [ProductController::class, 'sorting'])->name('products.sorting');
    Route::post('/products-sorting', [ProductController::class, 'storeSorting']);
    // End products

    // product-inventory
    Route::resource('product-inventories', ProductInventoryController::class);
    Route::post('/product-inventories-action', [ProductInventoryController::class, 'action'])->name('product-inventories.action');
    Route::post('/product-inventories-media', [ProductInventoryController::class, 'media'])->name('product-inventories.media');
    Route::get('/product-inventories-sorting', [ProductInventoryController::class, 'sorting'])->name('product-inventories.sorting');
    Route::post('/product-inventories-sorting', [ProductInventoryController::class, 'storeSorting']);
    // End product-inventory

    // collections
    Route::resource('collections', CollectionController::class);
    Route::post('/collections-media', [CollectionController::class, 'media'])->name('collections.media');
    Route::post('/collections-action', [CollectionController::class, 'action'])->name('collections.action');
    Route::get('/collections-sorting', [CollectionController::class, 'sorting'])->name('collections.sorting');
    Route::post('/collections-sorting', [CollectionController::class, 'storeSorting']);
    // End collections

    Route::resource('local-packages', LocalPackageController::class);
    Route::post('/local-packages-media', [LocalPackageController::class, 'media'])->name('local-packages.media');
    Route::post('/local-packages-action', [LocalPackageController::class, 'action'])->name('local-packages.action');
    Route::get('/local-packages-sorting', [LocalPackageController::class, 'sorting'])->name('local-packages.sorting');
    Route::post('/local-packages-sorting', [LocalPackageController::class, 'storeSorting']);

    Route::resource('tour-packages', TourPackageController::class);
    Route::post('/tour-packages-media', [TourPackageController::class, 'media'])->name('tour-packages.media');
    Route::post('/tour-packages-action', [TourPackageController::class, 'action'])->name('tour-packages.action');
    Route::get('/tour-packages-sorting', [TourPackageController::class, 'sorting'])->name('tour-packages.sorting');
    Route::post('/tour-packages-sorting', [TourPackageController::class, 'storeSorting']);

    Route::resource('fixed-prices', FixedPriceController::class);
    Route::post('/fixed-prices-media', [FixedPriceController::class, 'media'])->name('fixed-prices.media');
    Route::post('/fixed-prices-action', [FixedPriceController::class, 'action'])->name('fixed-prices.action');
    Route::get('/fixed-prices-sorting', [FixedPriceController::class, 'sorting'])->name('fixed-prices.sorting');
    Route::post('/fixed-prices-sorting', [FixedPriceController::class, 'storeSorting']);

    Route::resource('route-fares', RouteFareController::class);
    // Route::post('/route-fares-media', [RouteFareController::class, 'media'])->name('route-fares.media');
    Route::post('/route-fares-action', [RouteFareController::class, 'action'])->name('route-fares.action');

    Route::resource('discounts', DiscountController::class);
    Route::post('/discounts-media', [DiscountController::class, 'media'])->name('discounts.media');
    Route::post('/discounts-action', [DiscountController::class, 'action'])->name('discounts.action');
    Route::get('/discounts-sorting', [DiscountController::class, 'sorting'])->name('discounts.sorting');
    Route::post('/discounts-sorting', [DiscountController::class, 'storeSorting']);

    Route::resource('projects', ProjectController::class);
    Route::post('/projects-media', [ProjectController::class, 'media'])->name('projects.media');
    Route::post('/projects-action', [ProjectController::class, 'action'])->name('projects.action');
    Route::get('/projects-sorting', [ProjectController::class, 'sorting'])->name('projects.sorting');
    Route::post('/projects-sorting', [ProjectController::class, 'storeSorting']);

    Route::resource('invoices', InvoiceController::class);
    Route::post('/invoices-media', [InvoiceController::class, 'media'])->name('invoices.media');
    Route::post('/invoices-action', [InvoiceController::class, 'action'])->name('invoices.action');
    Route::get('/invoices-sorting', [InvoiceController::class, 'sorting'])->name('invoices.sorting');
    Route::post('/invoices-sorting', [InvoiceController::class, 'storeSorting']);
    Route::post('/invoice-download/{slug}', [InvoiceController::class, 'download'])->name('invoices.download');

    // brands
    Route::resource('brands', BrandController::class);
    Route::post('/brands-media', [BrandController::class, 'media'])->name('brands.media');
    Route::get('/brands-sorting', [BrandController::class, 'sorting'])->name('brands.sorting');
    Route::post('/brands-sorting', [BrandController::class, 'storeSorting']);
    Route::post('/brands-action', [BrandController::class, 'action'])->name('brands.action');
    // End brands

    Route::resource('send-messages', SendMessageController::class);
    Route::post('/send-messages-media', [SendMessageController::class, 'media'])->name('send-messages.media');
    Route::get('/send-messages-sorting', [SendMessageController::class, 'sorting'])->name('send-messages.sorting');
    Route::post('/send-messages-sorting', [SendMessageController::class, 'storeSorting']);
    Route::post('/send-messages-action', [SendMessageController::class, 'action'])->name('send-messages.action');

    Route::resource('payments', PaymentController::class);
    Route::post('/payments-media', [PaymentController::class, 'media'])->name('payments.media');
    Route::get('/payments-sorting', [PaymentController::class, 'sorting'])->name('payments.sorting');
    Route::post('/payments-sorting', [PaymentController::class, 'storeSorting']);
    Route::post('/payments-action', [PaymentController::class, 'action'])->name('payments.action');

    Route::resource('service-cities', ServiceCityController::class);
    Route::post('/service-cities-media', [ServiceCityController::class, 'media'])->name('service-cities.media');
    Route::get('/service-cities-sorting', [ServiceCityController::class, 'sorting'])->name('service-cities.sorting');
    Route::post('/service-cities-sorting', [ServiceCityController::class, 'storeSorting']);
    Route::post('/service-cities-action', [ServiceCityController::class, 'action'])->name('service-cities.action');

    Route::resource('api-cities', ApiCityController::class);
    Route::post('/api-cities-media', [ApiCityController::class, 'media'])->name('api-cities.media');
    Route::get('/api-cities-sorting', [ApiCityController::class, 'sorting'])->name('api-cities.sorting');
    Route::post('/api-cities-sorting', [ApiCityController::class, 'storeSorting']);
    Route::post('/api-cities-action', [ApiCityController::class, 'action'])->name('api-cities.action');

    Route::resource('pages', PageController::class);
    Route::post('/pages-action', [PageController::class, 'action'])->name('pages.action');

    Route::post('/pages-media', [PageController::class, 'media'])->name('pages.media');

    // sizes
    Route::resource('sizes', SizeController::class);
    Route::post('/sizes-media', [SizeController::class, 'media'])->name('sizes.media');
    Route::get('/sizes-sorting', [SizeController::class, 'sorting'])->name('sizes.sorting');
    Route::post('/sizes-sorting', [SizeController::class, 'storeSorting']);
    Route::post('/sizes-action', [SizeController::class, 'action'])->name('sizes.action');

    // End sizes

    // tags
    Route::resource('tags', TagController::class);
    Route::post('/tags-media', [TagController::class, 'media'])->name('tags.media');

    Route::get('/tags-sorting', [TagController::class, 'sorting'])->name('tags.sorting');
    Route::post('/tags-sorting', [TagController::class, 'storeSorting']);
    Route::post('/tags-action', [TagController::class, 'action'])->name('tags.action');

    // End tags

    // types
    Route::resource('types', TypeController::class);
    Route::post('/types-media', [TypeController::class, 'media'])->name('types.media');
    Route::get('/types-sorting', [TypeController::class, 'sorting'])->name('types.sorting');
    Route::post('/types-sorting', [TypeController::class, 'storeSorting']);
    Route::post('/types-action', [TypeController::class, 'action'])->name('types.action');
    // End types

    // materials
    Route::resource('materials', MaterialController::class);
    Route::get('/materials-sorting', [MaterialController::class, 'sorting'])->name('materials.sorting');
    Route::post('/materials-sorting', [MaterialController::class, 'storeSorting']);
    Route::post('/materials-action', [MaterialController::class, 'action'])->name('materials.action');
    // End materials

    // colors
    Route::resource('colors', ColorController::class);
    Route::get('/colors-sorting', [ColorController::class, 'sorting'])->name('colors.sorting');
    Route::post('/colors-sorting', [ColorController::class, 'storeSorting']);
    Route::post('/colors-action', [ColorController::class, 'action'])->name('colors.action');
    // End colors

    // purchases
    Route::resource('purchases', PurchaseController::class);
    Route::post('/purchases-media', [PurchaseController::class, 'media'])->name('purchases.media');
    // End purchases

    // orders
    Route::resource('orders', OrderController::class);
    Route::post('/orders-action', [OrderController::class, 'action'])->name('orders.action');
    Route::post('/orders-drivers-cars', [OrderController::class, 'driversCars'])->name('orders.drivers-cars');

    Route::resource('partner-orders', OrderController::class);
    Route::post('/partner-orders-action', [OrderController::class, 'action'])->name('partner-orders.action');
    Route::post('/partner-orders-drivers-cars', [OrderController::class, 'driversCars'])->name('partner-orders.drivers-cars');

    Route::resource('easycab-orders', OrderController::class);
    Route::post('/easycab-orders-action', [OrderController::class, 'action'])->name('easycab-orders.action');
    Route::post('/easycab-orders-drivers-cars', [OrderController::class, 'driversCars'])->name('easycab-orders.drivers-cars');

    // abandoned-carts
    Route::resource('abandoned-carts', AbandonedCartController::class);

    // users
    Route::resource('users', UserController::class);
    Route::get('/users-sorting', [UserController::class, 'sorting'])->name('users.sorting');
    Route::post('/users-action', [UserController::class, 'action'])->name('users.action');
    Route::post('/users-sorting', [UserController::class, 'storeSorting']);
    Route::post('/users-media', [UserController::class, 'media'])->name('users.media');
    Route::post('/active-plan', [UserController::class, 'activePlan'])->name('users.active-plan');

    Route::resource('partners', UserController::class);
    Route::get('/partners-sorting', [UserController::class, 'sorting'])->name('partners.sorting');
    Route::post('/partners-action', [UserController::class, 'action'])->name('partners.action');
    Route::post('/partners-sorting', [UserController::class, 'storeSorting']);
    Route::post('/partners-media', [UserController::class, 'media'])->name('partners.media');

    // sliders
    Route::resource('sliders', SliderController::class);
    Route::get('/sliders-sorting', [SliderController::class, 'sorting'])->name('sliders.sorting');
    Route::post('/sliders-action', [SliderController::class, 'action'])->name('sliders.action');
    Route::post('/sliders-sorting', [SliderController::class, 'storeSorting']);
    Route::post('/sliders-media', [SliderController::class, 'media'])->name('sliders.media');

    // End sliders

    Route::resource('galleries', GalleryController::class);
    Route::get('/galleries-sorting', [GalleryController::class, 'sorting'])->name('galleries.sorting');
    Route::post('/galleries-action', [GalleryController::class, 'action'])->name('galleries.action');
    Route::post('/galleries-sorting', [GalleryController::class, 'storeSorting']);
    Route::post('/galleries-media', [GalleryController::class, 'media'])->name('galleries.media');

    Route::resource('media-centres', MediaCentreController::class);
    Route::get('/media-centres-sorting', [MediaCentreController::class, 'sorting'])->name('media-centres.sorting');
    Route::post('/media-centres-action', [MediaCentreController::class, 'action'])->name('media-centres.action');
    Route::post('/media-centres-sorting', [MediaCentreController::class, 'storeSorting']);
    Route::post('/media-centres-media', [MediaCentreController::class, 'media'])->name('media-centres.media');

    // testimonials
    Route::resource('testimonials', TestimonialController::class);
    Route::post('/testimonials-action', [TestimonialController::class, 'action'])->name('testimonials.action');
    Route::get('/testimonials-sorting', [TestimonialController::class, 'sorting'])->name('testimonials.sorting');
    Route::post('/testimonials-sorting', [TestimonialController::class, 'storeSorting']);
    Route::post('/testimonials-media', [TestimonialController::class, 'media'])->name('testimonials.media');
    // End testimonials

    Route::resource('jobs', JobController::class);
    Route::post('/jobs-action', [JobController::class, 'action'])->name('jobs.action');
    Route::get('/jobs-sorting', [JobController::class, 'sorting'])->name('jobs.sorting');
    Route::post('/jobs-sorting', [JobController::class, 'storeSorting']);
    Route::post('/jobs-media', [JobController::class, 'media'])->name('jobs.media');

    // faqs
    Route::resource('faqs', FrequentlyAskedQuestionController::class);
    Route::get('/faqs-sorting', [FrequentlyAskedQuestionController::class, 'sorting'])->name('faqs.sorting');
    Route::post('/faqs-action', [FrequentlyAskedQuestionController::class, 'action'])->name('faqs.action');

    Route::post('/faqs-sorting', [FrequentlyAskedQuestionController::class, 'storeSorting']);
    // End faqs

    // teams
    Route::resource('teams', TeamController::class);
    Route::get('/teams-sorting', [TeamController::class, 'sorting'])->name('teams.sorting');
    Route::post('/teams-sorting', [TeamController::class, 'storeSorting']);
    Route::post('/teams-media', [TeamController::class, 'media'])->name('teams.media');
    // End teams

    // youtube-videos
    Route::resource('youtube-videos', YoutubeVideoController::class);
    Route::post('/youtube-videos-action', [YoutubeVideoController::class, 'action'])->name('youtube-videos.action');

    Route::get('/youtube-videos-sorting', [YoutubeVideoController::class, 'sorting'])->name('youtube-videos.sorting');
    Route::post('/youtube-videos-sorting', [YoutubeVideoController::class, 'storeSorting']);
    // End youtube-videos

    // videos
    Route::resource('videos', VideoController::class);
    Route::post('/videos-action', [VideoController::class, 'action'])->name('videos.action');

    Route::get('/videos-sorting', [VideoController::class, 'sorting'])->name('videos.sorting');
    Route::post('/videos-sorting', [VideoController::class, 'storeSorting']);
    Route::post('/videos-media', [VideoController::class, 'media'])->name('videos.media');
    // End videos

    // enquiries
    Route::resource('enquiries', EnquiryController::class);

    Route::resource('search-cabs', SearchCabController::class);

    // blogs
    Route::resource('blogs', BlogController::class);
    Route::post('/blogs-action', [BlogController::class, 'action'])->name('blogs.action');

    Route::get('/blogs-sorting', [BlogController::class, 'sorting'])->name('blogs.sorting');
    Route::post('/blogs-sorting', [BlogController::class, 'storeSorting']);
    Route::post('/blogs-media', [BlogController::class, 'media'])->name('blogs.media');
    // End blogs

    // currencies
    Route::resource('currencies', CurrencyController::class);
    Route::get('/currencies-sorting', [CurrencyController::class, 'sorting'])->name('currencies.sorting');
    Route::post('/currencies-sorting', [CurrencyController::class, 'storeSorting']);
    Route::post('/currencies-media', [CurrencyController::class, 'media'])->name('currencies.media');
    // End currencies

    // countries
    Route::resource('countries', CountryController::class);

    // states
    Route::resource('states', StateController::class);
    Route::post('/states-action', [StateController::class, 'action'])->name('states.action');

    Route::post('/states-by-country-id', [StateController::class, 'listByCountryId'])->name('states-by-country-id');

    // cities
    Route::resource('cities', CityController::class);
    Route::post('/cities-action', [CityController::class, 'action'])->name('cities.action');

});
