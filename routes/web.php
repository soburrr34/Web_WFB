<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\KasirController;

Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/meja/{nomor}', function ($nomor) {
    session(['table_number' => $nomor]);
    return redirect()->route('beranda')->with('success', 'Selamat datang di Meja ' . $nomor);
})->name('table.entry');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Akses User & Guest (QR)
    Route::middleware('role:user,admin')->group(function () {
        Route::get('/menu-list', [MenuController::class, 'list'])->name('menu.list'); 
        Route::get('/pemesanan', [OrderController::class, 'index'])->name('pemesanan.index');
        Route::post('/pemesanan', [OrderController::class, 'store'])->name('pemesanan.store');
    });

    // Akses Kasir & Admin (Manajemen Pesanan & Menu)
    Route::middleware('role:kasir,admin')->group(function () {
        Route::resource('menu', MenuController::class);
        Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
        Route::patch('/kasir/order/{order}/status', [KasirController::class, 'updateStatus'])->name('kasir.updateStatus');
        Route::post('/kasir/order/{order}/payment', [KasirController::class, 'confirmPayment'])->name('kasir.confirmPayment');
    });

    // Akses Admin (Full)
    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
        Route::get('/inventori', [AdminController::class, 'inventori'])->name('inventori');
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    });
});
