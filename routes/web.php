<?php

use App\Http\Controllers\Admin\BarangController as AdminBarangController;
use App\Http\Controllers\Admin\BarangMasukController as AdminBarangMasukController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KasirController as AdminKasirController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasbonController;
use App\Http\Controllers\Kasir\BarangController as KasirBarangController;
use App\Http\Controllers\Kasir\PosController;
use App\Http\Controllers\Kasir\RiwayatController;
use Illuminate\Support\Facades\Route;

// Halaman utama arahkan ke login atau sesuai role
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('kasir.pos');
    }

    return redirect()->route('login');
});

// Login & Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman Khusus Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'cekrole:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/kasir', [AdminKasirController::class, 'index'])->name('kasir.index');
        Route::post('/kasir', [AdminKasirController::class, 'store'])->name('kasir.store');
        Route::put('/kasir/{kasir}', [AdminKasirController::class, 'update'])->name('kasir.update');
        Route::delete('/kasir/{kasir}', [AdminKasirController::class, 'destroy'])->name('kasir.destroy');

        Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [AdminKategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');

        Route::get('/barang', [AdminBarangController::class, 'index'])->name('barang.index');
        Route::post('/barang', [AdminBarangController::class, 'store'])->name('barang.store');
        Route::put('/barang/{barang}', [AdminBarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{barang}', [AdminBarangController::class, 'destroy'])->name('barang.destroy');

        Route::get('/barang-masuk', [AdminBarangMasukController::class, 'index'])->name('barang_masuk.index');
        Route::post('/barang-masuk', [AdminBarangMasukController::class, 'store'])->name('barang_masuk.store');

        Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    });

// Halaman Bersama (Admin & Kasir yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/kasbon', [KasbonController::class, 'index'])->name('kasbon.index');
    Route::post('/kasbon/{penjualan}/lunasi', [KasbonController::class, 'lunasi'])->name('kasbon.lunasi');
    Route::get('/kasir/struk/{penjualan}', [PosController::class, 'struk'])->name('kasir.struk');
});

// Halaman Khusus Kasir
Route::prefix('kasir')
    ->name('kasir.')
    ->middleware(['auth', 'cekrole:kasir'])
    ->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos');
        Route::post('/pos/transaksi', [PosController::class, 'store'])->name('pos.store');
        Route::get('/barang', [KasirBarangController::class, 'index'])->name('barang');
        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    });
