<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminLoginController;
use App\Http\Controllers\admin\SubCategoryController;
use App\Http\Controllers\admin\HomeController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\OrderControllerOfAdmin;
use App\Http\Controllers\admin\AdminProfileController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\user\CartController;
use App\Http\Controllers\user\UserControllerofWeb;
use App\Http\Controllers\user\ForgotPasswordController;
use App\Http\Controllers\user\ResetPasswordController;
use App\Http\Controllers\user\OrderController;
use App\Http\Controllers\user\SettingController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\user\WishlistController;
use App\Http\Controllers\admin\PageController;
use App\Http\Controllers\user\AuthController;
use App\Http\Controllers\admin\BrandController;
use App\Http\Controllers\user\ShippingController;
use App\Http\Controllers\admin\CategoryController;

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

// Public API Routes (No Authentication Required)
Route::get('/home', [FrontController::class, 'index'])->name('api.front.home');
Route::get('/shop', [ShopController::class, 'index'])->name('api.shop.index');
Route::get('/shop/{categorySlug}/{subcategorySlug}', [ShopController::class, 'index'])->name('api.shop.subcategory');
Route::get('/product/{slug}', [ShopController::class, 'product'])->name('api.front.product');
Route::get('/category/{categorySlug}', [ShopController::class, 'category'])->name('api.front.category');
Route::get('/subcategory/{categorySlug}/{subcategorySlug}', [ShopController::class, 'subcategory'])->name('api.front.subcategory');
Route::get('/search', [SearchController::class, 'search'])->name('api.search');
Route::get('/search-suggestions', [SearchController::class, 'suggestions'])->name('api.search.suggestions');

// User API Routes
Route::prefix('user')->group(function () {
    // Guest Routes (No Authentication Required)
    Route::middleware('guest')->group(function () {
        Route::post('/login', [AuthController::class, 'apiLogin'])->name('api.user.login');
        Route::post('/register', [AuthController::class, 'apiRegister'])->name('api.user.register');

        // Forgot Password Routes
        Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('api.password.email');
        Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('api.password.update');
    });

    // Authenticated User Routes (Requires Sanctum Token)
    Route::middleware('auth:sanctum')->group(function () {
        // Ensure the user has role = 1
        Route::middleware('user.auth')->group(function () {
            Route::post('/update-location', [UserControllerofWeb::class, 'updateLocation'])->name('api.user.update-location');
            Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('api.user.dashboard');

            // Wishlist
            Route::get('/wishlist', [WishlistController::class, 'index'])->name('api.wishlist.index');
            Route::post('/wishlist/add/{productId}', [WishlistController::class, 'addToWishlist'])->name('api.wishlist.add');
            Route::delete('/wishlist/remove/{productId}', [WishlistController::class, 'removeFromWishlist'])->name('api.wishlist.remove');

            // Cart
            Route::get('/cart', [CartController::class, 'index'])->name('api.cart.index');
            Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('api.cart.add');
            Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('api.cart.remove');
            Route::post('/cart/update', [CartController::class, 'update'])->name('api.cart.update');
            Route::post('/cart/reset', [CartController::class, 'resetCart'])->name('api.cart.reset');

            // Checkout and Orders
            Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('api.cart.checkout');
            Route::post('/cart/checkout/process', [CartController::class, 'processCheckout'])->name('api.cart.checkout.process');
            Route::get('/cart/payment/{order}', [CartController::class, 'showPayment'])->name('api.cart.payment');
            Route::post('/cart/verify-payment', [CartController::class, 'verifyPayment'])->name('api.cart.verify.payment');
            Route::get('/orders', [OrderController::class, 'index'])->name('api.user.orders');

            // Shipping
            Route::post('/checkout/shipping/save', [ShippingController::class, 'saveShippingAddress'])->name('api.shipping.save');
            Route::put('/shipping/{id}', [ShippingController::class, 'update'])->name('api.shipping.update');

            // Settings
            Route::get('/settings', [SettingController::class, 'index'])->name('api.user.settings');
            Route::post('/settings/update', [SettingController::class, 'update'])->name('api.user.settings.update');

            // Logout
            Route::post('/logout', [AuthController::class, 'apiLogout'])->name('api.user.logout');
        });
    });
});

// Admin API Routes
Route::prefix('admin')->group(function () {
    // Guest Routes (No Authentication Required)
    Route::middleware('admin.guest')->group(function () {
        Route::post('/login', [AdminLoginController::class, 'apiLogin'])->name('api.admin.login');
    });

    // Authenticated Admin Routes (Requires Sanctum Token)
    Route::middleware('auth:sanctum')->group(function () {
        // Ensure the user has admin role
        Route::middleware('admin.auth')->group(function () {
            Route::get('/dashboard', [HomeController::class, 'index'])->name('api.admin.dashboard');
            Route::post('/logout', [AdminLoginController::class, 'apiLogout'])->name('api.admin.logout');

            // Admin Profile
            Route::get('/settings', [AdminProfileController::class, 'settings'])->name('api.admin.settings');
            Route::put('/profile/update', [AdminProfileController::class, 'updateProfile'])->name('api.admin.profile.update');
            Route::put('/password/update', [AdminProfileController::class, 'updatePassword'])->name('api.admin.password.update');

            // Users
            Route::get('/users', [UserController::class, 'index'])->name('api.admin.users.index');
            Route::post('/users', [UserController::class, 'store'])->name('api.admin.users.store');
            Route::get('/users/{user}', [UserController::class, 'show'])->name('api.admin.users.show');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('api.admin.users.update');
            Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('api.admin.users.toggleStatus');

            // Orders
            Route::get('/orders', [OrderControllerOfAdmin::class, 'index'])->name('api.admin.orders.index');
            Route::get('/orders/{orderId}', [OrderControllerOfAdmin::class, 'show'])->name('api.admin.orders.show');
            Route::put('/orders/{orderId}/status', [OrderControllerOfAdmin::class, 'updateStatus'])->name('api.admin.orders.updateStatus');

            // Pages
            Route::get('/pages', [PageController::class, 'index'])->name('api.admin.pages.index');

            // Categories
            Route::get('/categories', [CategoryController::class, 'index'])->name('api.categories.list');
            Route::post('/categories', [CategoryController::class, 'store'])->name('api.categories.store');
            Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('api.categories.show');
            Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('api.categories.update');
            Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('api.categories.destroy');
            Route::post('/categories/get-slug', [CategoryController::class, 'getSlug'])->name('api.categories.getSlug');
            Route::post('/categories/upload-image', [CategoryController::class, 'uploadImage'])->name('api.categories.uploadImage');

            // Subcategories
            Route::get('/sub-categories', [SubCategoryController::class, 'index'])->name('api.sub-categories.index');
            Route::post('/sub-categories', [SubCategoryController::class, 'store'])->name('api.sub-categories.store');
            Route::get('/sub-categories/{subCategory}', [SubCategoryController::class, 'show'])->name('api.sub-categories.show');
            Route::put('/sub-categories/{subCategory}', [SubCategoryController::class, 'update'])->name('api.sub-categories.update');
            Route::delete('/sub-categories/{subCategory}', [SubCategoryController::class, 'destroy'])->name('api.sub-categories.destroy');

            // Brands
            Route::get('/brands', [BrandController::class, 'index'])->name('api.brands.index');
            Route::post('/brands', [BrandController::class, 'store'])->name('api.brands.store');
            Route::get('/brands/{brand}', [BrandController::class, 'show'])->name('api.brands.show');
            Route::put('/brands/{brand}', [BrandController::class, 'update'])->name('api.brands.update');
            Route::delete('/brands/{brand}', [BrandController::class, 'destroy'])->name('api.brands.destroy');

            // Products
            Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');
            Route::post('/products', [ProductController::class, 'store'])->name('api.products.store');
            Route::get('/products/{product}', [ProductController::class, 'show'])->name('api.products.show');
            Route::put('/products/{product}', [ProductController::class, 'update'])->name('api.products.update');
            Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('api.products.destroy');
            Route::post('/products/{product}/gallery', [ProductController::class, 'addGalleryImage'])->name('api.products.gallery.add');
            Route::post('/products/get-slug', [ProductController::class, 'getSlug'])->name('api.products.getSlug');
            Route::get('/products/{product}/gallery', [ProductController::class, 'gallery'])->name('api.products.gallery');
            Route::delete('/products/{product}/gallery/{image}', [ProductController::class, 'deleteGalleryImage'])->name('api.products.gallery.delete');
            Route::post('/products/{product}/gallery/sort', [ProductController::class, 'sortGallery'])->name('api.products.gallery.sort');
        });
    });
});