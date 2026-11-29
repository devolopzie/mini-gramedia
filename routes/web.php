<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\SubscriptionPackageController;
use App\Http\Controllers\SubscriptionPackageBookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

// Route yang bisa diakses siapa saja (Guest & Login)
Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::post('/payments/midtrans-notification', [CheckoutController::class, 'receive'])->name('payments.midtrans-notification');
Route::get('/kategori/{id}', [HomeController::class, 'categoryBooks'])->name('category.books');
Route::get('/paket-langganan/{id}', [HomeController::class, 'packageDetail'])->name('subscription-package.show');
Route::get('/paket-langganan/{id}/checkout', [HomeController::class, 'packageCheckout'])->name('subscription-package.checkout');
Route::post('/paket-langganan/{id}/checkout', [HomeController::class, 'processPayment'])->name('subscription-package.payment');
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');

// Route untuk pengguna yang belum login (Guest)
Route::middleware(['isGuest'])->group(function () {
    Route::get('/register', function () {
        return view('register');
    })->name('register');
    Route::post('/register', [UserController::class, 'register'])->name('register.store')->middleware('throttle:5,1');

    Route::get('/login', function () {
        return view('login');
    })->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.store')->middleware('throttle:5,1');
});

// Route untuk pengguna yang sudah login (Logged In)
Route::middleware(['isLoggedIn'])->group(function () {
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout.post');

    // Keranjang belanja
    Route::get('/cart', [CartController::class, 'index'])->name('carts');
    Route::post('/cart', [CartController::class, 'store'])->name('carts.store');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('carts.destroy');

    // Checkout & Struk PDF
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkouts.store');
    Route::get('/checkout/{id}', [CheckoutController::class, 'show'])->name('checkouts.show');
    Route::get('/checkouts/{id}/struk', [CheckoutController::class, 'struk'])->name('checkouts.struk');

    // Route dengan prefix admin (hanya bisa diakses oleh role admin)
    Route::prefix('admin')->name('admin.')->middleware(['isAdmin'])->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Route ekspor Excel untuk Kategori Buku (harus sebelum resource)
        Route::get('kategori-buku/export', [BookCategoryController::class, 'exportExcel'])->name('kategori-buku.export');

        // Route ekspor Excel untuk Buku dan Paket Langganan (harus sebelum resource)b
        Route::get('books/export', [\App\Http\Controllers\BookController::class, 'exportExcel'])->name('books.export');
        Route::get('paket-langganan/export', [SubscriptionPackageController::class, 'exportExcel'])->name('paket-langganan.export');

        //resource
        Route::resource('kategori-buku', BookCategoryController::class);
        Route::resource('paket-langganan', SubscriptionPackageController::class);
        // Kelola buku dalam paket langganan
        Route::get('paket-langganan/{packageId}/books', [SubscriptionPackageBookController::class, 'index'])->name('subscription-package-books.index');
        Route::post('paket-langganan/{packageId}/books', [SubscriptionPackageBookController::class, 'store'])->name('subscription-package-books.store');
        Route::delete('paket-langganan/{packageId}/books/{id}', [SubscriptionPackageBookController::class, 'destroy'])->name('subscription-package-books.destroy');
        Route::resource('books', BookController::class)->except(['show']); //untuk crud otomatis
    });
});

