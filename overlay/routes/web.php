<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\Role;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/katalog', [ShopController::class, 'catalog'])->name('catalog');
Route::get('/produk/{product:slug}', [ShopController::class, 'product'])->name('product');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Pembeli
Route::middleware(['auth', Role::class . ':buyer'])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
    Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/item/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/item/{item}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'place'])->name('checkout.place');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/bayar', [OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/sub/{sub}/terima', [OrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/ulasan/{product}', [OrderController::class, 'review'])->name('review');
});

// Penjual
Route::prefix('penjual')->name('seller.')->middleware(['auth', Role::class . ':seller'])->group(function () {
    Route::get('/', [SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/produk', [SellerController::class, 'products'])->name('products');
    Route::get('/produk/baru', [SellerController::class, 'create'])->name('products.create');
    Route::post('/produk', [SellerController::class, 'save'])->name('products.store');
    Route::get('/produk/{product}/ubah', [SellerController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [SellerController::class, 'save'])->name('products.update');
    Route::patch('/produk/{product}/toggle', [SellerController::class, 'toggle'])->name('products.toggle');
    Route::delete('/produk/{product}', [SellerController::class, 'destroy'])->name('products.destroy');
    Route::get('/pesanan', [SellerController::class, 'orders'])->name('orders');
    Route::post('/pesanan/{sub}/kirim', [SellerController::class, 'ship'])->name('orders.ship');
});

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', Role::class . ':admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/toko', [AdminController::class, 'stores'])->name('stores');
    Route::patch('/toko/{store}', [AdminController::class, 'storeStatus'])->name('stores.status');
    Route::get('/produk', [AdminController::class, 'products'])->name('products');
    Route::patch('/produk/{product}', [AdminController::class, 'productStatus'])->name('products.status');
    Route::patch('/produk/{product}/unggulan', [AdminController::class, 'featured'])->name('products.featured');
    Route::get('/kategori', [AdminController::class, 'categories'])->name('categories');
    Route::post('/kategori', [AdminController::class, 'categoryStore'])->name('categories.store');
    Route::delete('/kategori/{category}', [AdminController::class, 'categoryDestroy'])->name('categories.destroy');
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
});
