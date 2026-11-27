<?php

use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StatusLayananController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Kunci grup rute admin dengan middleware 'auth' dan IsAdmin::class
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('layanans', LayananController::class)->except(['show']);
        Route::patch('transaksis/{transaksi}/status', [StatusLayananController::class, 'update'])->name('transaksis.status');
    });
});

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('dashboard'); // Ke Dashboard Admin
        }
        return redirect()->route('home'); // Kasir langsung ke halaman Kasir
    }
    return view('auth.login');
});

// Halaman Kasir (Bisa diakses publik atau kasir yang sudah login)
Route::get('/kasir', [TransaksiController::class, 'index'])->name('home');
Route::post('/pesan', [TransaksiController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('transaksis.store');

// Halaman Khusus Admin
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('layanans', LayananController::class)->except(['show']);
        Route::patch('transaksis/{transaksi}/status', [StatusLayananController::class, 'update'])->name('transaksis.status');
    });
});

require __DIR__.'/auth.php';