<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\BrandController;

// Payment
use App\Http\Controllers\Payment\MomoController;
use App\Http\Controllers\Payment\PayPalController;

// User Profile
use App\Http\Controllers\ProfileController;

// Admin
use App\Http\Controllers\Admin\AdminController as AdminDash;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\OrderController as AdminOrder;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CouponController as AdminCoupon;

// Auth
use App\Http\Controllers\Auth\AuthenticatedSessionController;


/* ============================================================
| Static / Health
============================================================ */
Route::get('/favicon.ico', fn() => response('', 204));
Route::get('/health', fn() => response()->json(['status' => 'ok']));


/* ============================================================
| Home + Product Listing
============================================================ */
Route::get('/', [ProductController::class, 'home'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{key}', [ProductController::class, 'show'])->name('products.show');

Route::get('/search', [ProductController::class, 'search'])->name('search');


/* ============================================================
| Brand
============================================================ */
Route::get('/brands/{brand}', [BrandController::class, 'show'])->name('brand.show');


/* ============================================================
| Category + Player
============================================================ */
Route::get('/category/{category}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/players', [PlayerController::class, 'index'])->name('players.index');
Route::get('/players/{player:slug}', [PlayerController::class, 'show'])->name('players.show');


/* ============================================================
| Cart
|  -> CartController hiện đang dùng product ID,
|     nên dùng {product} (id), KHÔNG dùng {product:slug}.
============================================================ */
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/',                       [CartController::class, 'index'])->name('index');

    // Thêm giỏ: có thể post /cart/add với product_id trong request
    Route::post('/add',                   [CartController::class, 'add'])->name('add');

    // Hoặc /cart/add/{product} nếu bạn truyền id trong route
    Route::post('/add/{product}',         [CartController::class, 'add'])->name('add.product');

    // Update / Remove dùng product id
    Route::patch('/update/{product}',     [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{product}',    [CartController::class, 'remove'])->name('remove');

    Route::delete('/clear',               [CartController::class, 'clear'])->name('clear');

    // Ajax totals
    Route::get('/totals', [CartController::class, 'totals'])->name('totals');
});


/* ============================================================
| Checkout + Orders (auth required)
============================================================ */
Route::middleware('auth')->group(function () {

    // Checkout Page
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');

    // Đặt hàng COD / Online (method place trong controller)
    Route::post('/checkout/place', [OrderController::class, 'place'])->name('checkout.place');

    // ⭐ BUY NOW (MUA NGAY)
    Route::post('/checkout/buy-now/{product}', [OrderController::class, 'buyNow'])
        ->name('checkout.buyNow');

    // Orders
    Route::get('/orders',        [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}',[OrderController::class, 'show'])->name('orders.show');

    // Wishlist
    Route::get('/wishlist',                    [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product:slug}',    [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{wishlist}',      [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // User Profile
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');
});


/* ============================================================
| Payment - MoMo
============================================================ */
Route::prefix('payment/momo')->name('momo.')->group(function () {
    Route::post('/pay',   [MomoController::class, 'pay'])->name('pay');
    Route::get('/return', [MomoController::class, 'return'])->name('return');
    Route::post('/ipn',   [MomoController::class, 'ipn'])->name('ipn');
});


/* ============================================================
| Payment - PayPal
============================================================ */
Route::post('/payment/paypal',        [PayPalController::class, 'pay'])->name('paypal.pay');
Route::get('/payment/paypal/success', [PayPalController::class, 'success'])->name('paypal.success');
Route::get('/payment/paypal/cancel',  [PayPalController::class, 'cancel'])->name('paypal.cancel');


/* ============================================================
| Contact
============================================================ */
Route::get('/contact',  [ContactController::class, 'showForm'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.send');



/* ============================================================
| Static Pages
============================================================ */
Route::view('/about', 'about')->name('about');


/* ============================================================
| Admin Auth
============================================================ */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->middleware('guest')->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('guest');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth')->name('logout');
});


/* ============================================================
| Admin Panel (Auth + can:admin)
============================================================ */
Route::prefix('admin')->name('admin.')
    ->middleware(['auth', 'can:admin'])
    ->group(function () {

        Route::get('/', [AdminDash::class, 'index'])->name('dashboard');

        Route::resource('products',    AdminProduct::class);
        Route::resource('orders',      AdminOrder::class)->only(['index', 'show', 'update']);
        Route::resource('users',       AdminUser::class)->only(['index', 'edit', 'update', 'destroy']);
        Route::resource('categories',  AdminCategory::class);
        Route::resource('coupons',     AdminCoupon::class);

        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    });


/* ============================================================
| Breeze Auth
============================================================ */
require __DIR__ . '/auth.php';



/* ============================================================
| Fallback 404
============================================================ */
Route::fallback(function () {
    abort(404);
});
