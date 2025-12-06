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
use Illuminate\Support\Str;
use App\Helpers\OrderHelper;
use App\Http\Controllers\admin\BrandController;
use Illuminate\Http\Request;
use App\Http\Controllers\user\ShippingController;



use App\Http\Controllers\admin\CategoryController;
 /*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



// Route::get('/', function () {
//     return view('welcome');
// });


//Routes for Frontend User
Route::get('/',[FrontController::class, 'index'])->name('front.home');
 
Route::get('/shop',[ShopController::class, 'index'])->name('front.shop');

Route::get('shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('shop/{categorySlug}/{subcategorySlug}', [ShopController::class, 'index'])->name('shop.subcategory');

Route::get('/product/{slug}',[ShopController::class,'product'])->name('front.product');
// New routes for category and subcategory
Route::get('/category/{categorySlug}', [ShopController::class, 'category'])->name('front.category');
Route::get('/subcategory/{categorySlug}/{subcategorySlug}', [ShopController::class, 'subcategory'])->name('front.subcategory');

//For Cart 

 

//Route::get('/cart/reset', [CartController::class, 'resetCart']);




Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/search-suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');

Route::get('/clear-session', function () {
    session()->forget('wishlist');
    return "Session cleared!";
});
  
 

// User routes with 'user' prefix
Route::prefix('user')->group(function () {
    // Guest routes (accessible to non-authenticated users)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('user.login');
        Route::post('/login', [AuthController::class, 'login'])->name('user.login.post');

        Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('user.register');
        Route::post('/register', [AuthController::class, 'register'])->name('user.register.post');

        // Forgot Password Routes
        Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

    });

    // Authenticated routes (accessible only to users with role = 1)
    Route::middleware('user.auth')->group(function () {

        Route::post('/update-location', [UserControllerofWeb::class, 'updateLocation'])->name('user.update-location');
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('user.dashboard');

        
        Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/add/{productId}', [WishlistController::class, 'addToWishlist'])->name('wishlist.add');
        Route::delete('/wishlist/remove/{productId}', [WishlistController::class, 'removeFromWishlist'])->name('wishlist.remove'); // ✅ Use DELETE method
        // Add other protected routes here, e.g., cart routes
        Route::get('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
        
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
        Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
        Route::get('/cart/reset', [CartController::class, 'resetCart'])->name('cart.reset');


        Route::get('/products', [ProductController::class, 'index'])->name('products');

       
        
        Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
        Route::post('/cart/checkout/process', [CartController::class, 'processCheckout'])->name('cart.checkout.process');
        Route::get('/cart/payment/{order}', [CartController::class, 'showPayment'])->name('cart.payment');
        Route::match(['get', 'post'], '/cart/verify-payment', [CartController::class, 'verifyPayment'])->name('cart.verify.payment');
        Route::get('/orders', [OrderController::class, 'index'])->name('user.orders');
           
       
        Route::post('/checkout/shipping/save', [ShippingController::class, 'saveShippingAddress'])->name('shipping.save');
            
        Route::get('/settings', [SettingController::class, 'index'])->name('user.settings');
        Route::post('/settings/update', [SettingController::class, 'update'])->name('user.settings.update'); // Ensure this route is defined
        Route::put('/shipping/{id}', [ShippingController::class, 'update'])->name('shipping.update');
        Route::post('/logout', [AuthController::class, 'logout'])->name('user.logout');

    });
});
 









 
//Route for Admin
 Route::group(['prefix' => 'admin' ], function(){



    Route::group(['middleware' => ['admin.guest']], function(){
        Route::get('/login', [AdminLoginController::class, 'index'])->name('admin.login');
        Route::post('/authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
 
    });
    



    Route::group(['middleware' => ['admin.auth']], function(){


        Route::get('/dashboard', [HomeController::class, 'index'])->name('admin.dashboard');
        Route::get('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

        Route::get('/settings', [AdminProfileController::class, 'settings'])->name('admin.settings');
        Route::put('/profile/update', [AdminProfileController::class, 'updateProfile'])->name('admin.profile.update');
        
        Route::get('/change-password', [AdminProfileController::class, 'changePassword'])->name('admin.change-password');
        Route::put('/password/update', [AdminProfileController::class, 'updatePassword'])->name('admin.password.update');



//Users Routes
 
Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
 
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggleStatus');

  


// Order Routes 
Route::get('/orders', [OrderControllerOfAdmin::class, 'index'])->name('admin.orders.index');  // List all orders
Route::get('/orders/{orderId}', [OrderControllerOfAdmin::class, 'show'])->name('admin.orders.show');  // Show a specific order

 // Update the status of a specific order
Route::put('/orders/{orderId}/status', [OrderControllerOfAdmin::class, 'updateStatus'])->name('admin.orders.updateStatus');

 
//Pages Routes

Route::get('/pages', [PageController::class, 'index'])->name('admin.pages.index');  // List all orders


// Category Routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.list'); // Changed from categories.index to categories.list
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
Route::post('/get-slug', [CategoryController::class, 'getSlug'])->name('getSlug');


 

// SubCategory Routes
 
Route::get('/sub-categories', [SubCategoryController::class, 'index'])->name('sub-categories.index');
Route::get('/sub-categories/create', [SubCategoryController::class, 'create'])->name('sub-categories.create');
Route::post('/sub-categories', [SubCategoryController::class, 'store'])->name('sub-categories.store');
Route::get('/sub-categories/{subCategory}/edit', [SubCategoryController::class, 'edit'])->name('sub-categories.edit');
Route::put('/sub-categories/{subCategory}', [SubCategoryController::class, 'update'])->name('sub-categories.update');
Route::delete('/sub-categories/{subCategory}', [SubCategoryController::class, 'destroy'])->name('sub-categories.destroy');
 
 

 //Brands Routes
    Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
    Route::get('/brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::post('/brands', [BrandController::class, 'store'])->name('brands.store');
    Route::get('/brands/{brand}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('/brands/{brand}', [BrandController::class, 'update'])->name('brands.update');
    Route::delete('/brands/{brand}', [BrandController::class, 'destroy'])->name('brands.destroy');



  //Product  Routes
  
   Route::get('/products', [ProductController::class, 'index'])->name('products.index');
   Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
   Route::post('/products', [ProductController::class, 'store'])->name('products.store');
   Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
   Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
   Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
   Route::post('/products/{product}/gallery', [ProductController::class, 'addGalleryImage'])->name('products.gallery.add');
   Route::post('/products/get-slug', [ProductController::class, 'getSlug'])->name('products.getSlug');

   // New routes for gallery
   Route::get('/products/{product}/gallery', [ProductController::class, 'gallery'])->name('products.gallery');
   Route::delete('/products/{product}/gallery/{image}', [ProductController::class, 'deleteGalleryImage'])->name('products.gallery.delete');
   Route::post('/products/{product}/gallery/sort', [ProductController::class, 'sortGallery'])->name('products.gallery.sort');


//Upload Image Routes
Route::post('/categories/upload-image', [CategoryController::class, 'uploadImage'])->name('categories.uploadImage');


 
 });
});

