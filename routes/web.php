<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleAuthController;
use App\Http\Middleware\RoleMiddleware;
use App\Models\Banner;
    use App\Models\Product;
    use App\Models\Category;


use App\Http\Controllers\HomeController;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\ProductdetailController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Middleware\CheckVendorVerified;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\admin\AdminCategoryController;
use App\Http\Controllers\vendor\ProductController;
use App\Http\Middleware\vendormiddleware;
use App\Http\Controllers\admin\AdminBannerController;
use App\Http\Controllers\vendor\VendorOrderController;

Route::middleware(['web'])->group(function () { 

    // Root route - landing or home based on auth
 

    // Root route without auth middleware, showing home for all
    Route::get('/', [\App\Http\Controllers\RoleAuthController::class, 'dashboard'])->name('home');

    Route::get('/select-role', [\App\Http\Controllers\RoleAuthController::class, 'selectRole'])->name('auth.select-role');

    // Redirect /login without role to role selection page to satisfy auth redirect
    Route::get('/login', function() {
        return redirect()->route('auth.select-role');
    })->name('login');

    // Protected dashboard route
    Route::get('/dashboard', [RoleAuthController::class, 'dashboard'])->name('dashboard');

    // Logout route
    Route::post('/logout', [RoleAuthController::class, 'logout'])->name('logout');

    // Temporary GET logout route for testing
    Route::get('/logout', [RoleAuthController::class, 'logout']);

    // User management
    Route::post('admin/user/{action}/{userId}', [UserController::class, 'toggleBlock']);

    // User actions
    Route::post('/check-phone', [UserController::class, 'checkPhone'])->name('check.phone');
    Route::post('/authentication-verify-otp', [UserController::class, 'authenticationVerifyOtp'])->name('authentication.verify.otp')->withoutMiddleware(['csrf']);
    Route::post('/submit-phone-billing', [UserController::class, 'submitPhoneAndBilling'])->name('submit.phone.billing');
    Route::post('/verify-otp', [UserController::class, 'verifyOtp'])->name('verify.otp');
    Route::post('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');    
    Route::post('/place-order', [CheckoutController::class, 'placeOrder'])->name('place.order');    
    Route::get('/get-billing-info', [UserController::class, 'getBillingInfo'])->name('billing.info');

    // Home & category routes
    Route::get('Category/{category}', [CategoryController::class, 'detail'])->name('category');
    Route::get('Sub-Category/{category}/{sub_category}', [SubcategoryController::class, 'detail'])->name('category.sub_category');
    Route::get('Sub-Category/{category}/{sub_category}/{product_detail}', [ProductdetailController::class, 'detail'])->name('product_detail');

    // Cart & checkout
    Route::get('/cart-list/{slug}', [CartController::class,'list']);
    Route::get('/checkout/{slug}', [CheckoutController::class,'checkout'])->name('checkout');

    // User dashboard
    Route::middleware(['auth', RoleMiddleware::class . ':user'])->group(function () {
        Route::get('user', [UserController::class,'index'])->name('user.dashboard');
        Route::get('user/order-history', [UserController::class,'history'])->name('user.history');
        Route::get('user/settings', [UserController::class,'settings'])->name('user.settings');
        Route::post('user/settings/update', [UserController::class,'updateSettings'])->name('user.settings.update');
        Route::get('user/detail/{slug}', [UserController::class,'detail']);
        Route::get('user/{user_id?}', [UserController::class,'index'])->name('user.index');
    });

    // Vendor routes
    Route::get('vendor/test', function() {
        return 'Vendor test route works!';
    });
    Route::get('vendor/signup', [VendorController::class, 'signup'])->name('vendor.signup');
    Route::post('vendor/signup', [VendorController::class, 'register'])->name('vendor.register');
    Route::get('vendor/login', [VendorController::class,'login']);
    Route::post('vendor/login', [VendorController::class,'login_create']);
    Route::post('vendor/logout', [VendorController::class,'logout'])->name('vendor.logout');

    Route::prefix('vendor')->middleware(vendormiddleware::class)->group(function () {
        Route::get('/orders', [VendorController::class,'orders'])->name('vendor.orders');
    });

    Route::get('vendor/forget', [VendorController::class,'forget']);
    Route::get('vendor/', [VendorController::class,'index'])->middleware(vendormiddleware::class)->name('vendor.dashboard');

    // Routes that require verification (only POST/PUT/DELETE operations)
    Route::middleware([vendormiddleware::class, 'verified.vendor'])->group(function () {
        Route::post('vendor/add-product', [ProductController::class,'createproduct']);
        Route::put('vendor/edit-product/{p_id}', [ProductController::class,'updateproduct']);
        Route::delete('vendor/delete-product/{p_id}', [ProductController::class,'deleteproduct']);
        Route::put('vendor/profile', [VendorController::class,'updateprofile']);
    });

    // Routes that don't require verification (GET operations)
    Route::middleware([vendormiddleware::class])->group(function () {
        Route::get('vendor/add-product', [ProductController::class,'addproduct']);
        Route::get('vendor/view-product', [ProductController::class,'viewproduct']);
        Route::get('vendor/edit-product/{p_id}', [ProductController::class,'editproduct']);
        Route::get('vendor/order-detail/{order_id}', [VendorController::class,'orderdetail']);
        Route::get('vendor/users', [VendorController::class,'users']);
        Route::get('vendor/profile', [VendorController::class,'profile']);
    });

    // Admin routes
    Route::get('admin/login', [AdminController::class,'login']);
    Route::post('admin/login', [AdminController::class,'login_submit']);
    
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('admin/', [AdminController::class,'index']);
        Route::get('admin/order-detail/{slug}', [AdminController::class,'orderdetail'])->name('admin.order.detail');

        Route::get('admin/add-category', [AdminCategoryController::class,'addcategory']);
        Route::post('admin/add-category', [AdminCategoryController::class,'createcategory']);
        Route::get('admin/view-category', [AdminCategoryController::class,'viewcategory']);
        Route::get('admin/edit-category/{c_id}', [AdminCategoryController::class,'editcategory']);
        Route::put('admin/edit-category/{c_id}', [AdminCategoryController::class,'updatecategory']);
        Route::delete('admin/delete-category/{c_id}', [AdminCategoryController::class,'deletecategory']);

        Route::get('admin/users', [AdminController::class,'users']);
        Route::get('admin/vendors', [AdminController::class,'vendors']);
        Route::post('admin/vendor/verify/{id}', [AdminController::class,'verify'])->name('admin.vendor.verify');
        Route::post('admin/vendor/unverify/{id}', [AdminController::class,'unverify'])->name('admin.vendor.unverify');
        Route::get('admin/orders', [AdminController::class,'orders']);

        Route::get('admin/add-banner', [AdminBannerController::class,'addbanner']);
        Route::post('admin/add-banner', [AdminBannerController::class,'createbanner']);
        Route::get('admin/view-banner', [AdminBannerController::class,'viewbanner']);
        Route::delete('admin/delete-banner/{b_id}', [AdminBannerController::class,'deletebanner']);
    });

    // Test password reset email
    Route::get('/test-email', function () {
        $user = App\Models\User::first();
        $token = \Illuminate\Support\Str::random(60);
        
        try {
            $user->sendPasswordResetNotification($token);
            return 'Password reset email sent successfully! Check your mailtrap inbox or laravel.log';
        } catch (\Exception $e) {
            return 'Error: ' . $e->getMessage();
        }
    });
});
