<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\StaffController;

/*
|--------------------------------------------------------------------------
| ROUTE HALAMAN PUBLIK (Tanpa Login)
|--------------------------------------------------------------------------
*/

// 1.    PAGE (Halaman Depan)
Route::get('/', [HomeController::class, 'landingPage'])->name('landing');

// 2. AUTH ROUTES (Login, Register, dll) - Laravel bawaan
Auth::routes();

/*
|--------------------------------------------------------------------------
| ROUTE YANG BUTUH LOGIN (Semua User)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // === DASHBOARD USER (Customer) ===
    // Halaman belanja customer
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard-user', [HomeController::class, 'index'])->name('dashboard_user');
    
    // === KERANJANG (Cart) ===
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/add/{id}', [KeranjangController::class, 'add'])->name('keranjangs.add');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])->name('keranjangs.remove');
    Route::post('/keranjang/update/{id}', [KeranjangController::class, 'updateQuantity'])->name('keranjang.update');
    
    // === CHECKOUT ===
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    
    // === ORDERS (Riwayat Pesanan) ===
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    
    // === RESERVASI ===
    // === RESERVASI (Customer) ===
    Route::get('/reservasi', [ReservationController::class, 'index'])->name('reservasi.index');
    Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/history', [ReservationController::class, 'history'])->name('reservasi.history');
    
    
    // === REVIEW ===
    Route::get('/reviews/create/{id}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/reviews/{id}/edit', [ReviewController::class, 'edit'])->name('reviews.edit'); // Update View
    Route::put('/reviews/{id}', [ReviewController::class, 'update'])->name('reviews.update'); // Update Logic
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy'); // Delete Logic
});

/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS ADMIN & MANAGER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'Admin'])->group(function () {
    
    // === DASHBOARD ADMIN/MANAGER ===
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // === PRODUCTS (Kelola Menu) ===
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    
    // === ORDERS MANAGEMENT (Update Status) ===
    Route::post('/orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    // === PROMO MANAGEMENT ===
    Route::get('/promos', [PromoController::class, 'index'])->name('promos.index');
    Route::get('/promos/create', [PromoController::class, 'create'])->name('promos.create');
    Route::post('/promos', [PromoController::class, 'store'])->name('promos.store');
    Route::delete('/promos/{id}', [PromoController::class, 'destroy'])->name('promos.destroy');


    // === RESERVATION MANAGEMENT ===
    Route::get('/reservasi/admin', [ReservationController::class, 'adminIndex'])->name('reservasi.admin');
    Route::patch('/reservasi/{id}/status', [ReservationController::class, 'updateStatus'])->name('reservasi.updateStatus');
    Route::delete('/reservasi/{id}', [ReservationController::class, 'destroy'])->name('reservasi.destroy');

    // === REVIEW MANAGEMENT ===
    Route::get('/reviews/admin', [ReviewController::class, 'index'])->name('reviews.index_admin');
});


/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS MANAGER (Kelola Staff)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'IsManager'])->group(function () {

   // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::delete('/staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy');
});

// Route di routes/web.php
Route::get('/visimisi', function () {
    return view('visimisi'); 
})->name('visimisi');