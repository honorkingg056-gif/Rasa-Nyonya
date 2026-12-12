<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

// 1. RUTE HALAMAN UTAMA (LANDING PAGE)
Route::get('/', function () {
    if (auth()->check()) {
        return match(auth()->user()->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'courier' => redirect()->route('courier.dashboard'),
            default   => redirect()->route('customer.catalog'),
        };
    }
    return view('landing');
})->name('home');

// 2. RUTE AUTENTIKASI (LOGIN, REGISTER, LOGOUT)
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Register Customer
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// 3. RUTE CUSTOMER
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/katalog', [CustomerController::class, 'catalog'])->name('catalog');
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart'); // Ganti 'get' menjadi Route::get
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
    Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/update/{key}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/hapus/{key}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/order', [CustomerController::class, 'storeOrder'])->name('order.store');
    
    // Menu Terpisah: Tracking & Riwayat
    Route::get('/tracking', [CustomerController::class, 'tracking'])->name('tracking');
    Route::get('/riwayat', [CustomerController::class, 'history'])->name('history');

    // Alias agar rute 'customer.orders' tetap aman jika terpanggil di bagian lain
    Route::get('/pesanan-saya', [CustomerController::class, 'tracking'])->name('orders');
});

// 4. RUTE ADMIN DAPUR
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Kelola Pesanan
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
    Route::post('/pesanan/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.updateStatus');
    Route::post('/orders/{id}/update-status', [AdminController::class, 'updateOrderStatus']);
    Route::post('/orders/{id}/upload-proof', [AdminController::class, 'uploadPaymentProof'])->name('orders.uploadProof');

    // Kelola Menu
    Route::get('/menu', [AdminController::class, 'menus'])->name('menus');
    Route::post('/menu', [AdminController::class, 'storeMenu'])->name('menus.store');
    Route::put('/menu/{id}', [AdminController::class, 'updateMenu'])->name('menus.update');
    Route::delete('/menu/{id}', [AdminController::class, 'destroyMenu'])->name('menus.destroy');

    // Kelola Kurir
    Route::get('/kurir', [AdminController::class, 'couriers'])->name('couriers');
    Route::post('/couriers', [AdminController::class, 'storeCourier'])->name('couriers.store');
    Route::put('/couriers/{id}', [AdminController::class, 'updateCourier'])->name('couriers.update');
    Route::delete('/couriers/{id}', [AdminController::class, 'destroyCourier'])->name('couriers.destroy');

    // Kelola Pelanggan & Laporan
    Route::get('/pelanggan', [AdminController::class, 'customers'])->name('customers');
    Route::get('/laporan', [AdminController::class, 'reports'])->name('reports');
});

// 5. RUTE KURIR
Route::middleware(['auth', 'role:courier'])->prefix('courier')->name('courier.')->group(function () {
    Route::get('/dashboard', [CourierController::class, 'dashboard'])->name('dashboard');
    Route::get('/tugas', [CourierController::class, 'tasks'])->name('tasks');
    
    // Rute OTW & Selesai Upload Bukti
    Route::post('/tugas/{id}/mulai', [CourierController::class, 'updateStatus'])->name('tasks.start');
    Route::post('/tugas/{id}/selesai', [CourierController::class, 'uploadDeliveryProof'])->name('tasks.complete');
    
    Route::get('/riwayat', [CourierController::class, 'history'])->name('history');
});

// 6. RUTE PROFIL PENGGUNA
Route::middleware('auth')->group(function () {
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});