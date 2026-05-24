<?php

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WebhookController;


// --- RUTE UNTUK PENGUNJUNG (GUEST) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login_auth', [AuthController::class, 'login_auth'])->name('login.auth');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register_auth', [AuthController::class, 'createuser'])->name('CreateUser');

    // Rute Lupa & Reset Password
    Route::get('/lupa_password', [AuthController::class, 'showlupaPassowrdForm'])->name('password.request');
    Route::post('/lupa_password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset_password/{token}', function (string $token) {
        return view('Auth.resetPassword', ['token' => $token]);
    })->name('password.reset');
    Route::post('/reset_password', [AuthController::class, 'resetPassword'])->name('password.update');
});


// --- RUTE YANG MEMBUTUHKAN LOGIN (TERMASUK VERIFIKASI EMAIL) ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Proses Verifikasi Email
    Route::get('/email/verify', function () {
        return view('Auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware('throttle:6,1')->name('verification.send');
});


// --- RUTE UTAMA APLIKASI (WAJIB LOGIN DAN SUDAH VERIFIKASI EMAIL) ---
Route::middleware('verified')->group(function () {

    // Rute yang bisa diakses SEMUA ROLE (Admin & Customer)
    Route::get('/', [StoreController::class, 'Home'])->name('Home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/products', [ProductController::class, 'Product'])->name('products');

    Route::get('/products', [ProductController::class, 'Product'])->name('products');
    Route::get('/productdetail/{id_product}', [ProductController::class, 'ProdukDetail'])->name('detailProduct');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::post('/cart/remove/{id}', [CartController::class, 'delete'])->name('cart.remove');
    Route::get('/cart', [CartController::class, 'cart'])->name('cart')->middleware('auth');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::get('/order', [StoreController::class, 'PesananSaya'])->name('pesananSaya');
    Route::post('/orders/pay/{id}', [CheckoutController::class, 'payExisting'])->name('orders.pay');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success', [CheckoutController::class, 'storePayment'])->name('checkout.store');
    Route::get('/payment/success', [CheckoutController::class, 'storePayment'])->name('payment.success');
    Route::get('/search', [ProductController::class, 'search'])->name('products.search');



    // Rute yang HANYA BISA DIAKSES OLEH ADMIN
    Route::middleware('role:admin')->group(function () {
        // Sales
        Route::get('/sales', [SalesReportController::class, 'Index'])->name('sales');
        Route::post('/sales/{id_sales}/complete', [SalesReportController::class, 'completeSale'])->name('sales.complete');

        // Product Management
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id_product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id_product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id_product}', [ProductController::class, 'deleteProduct'])->name('products.delete');
    });
});
