<?php

use App\Http\Controllers\Admin\BarangController as AdminBarangController;
use App\Http\Controllers\Admin\BarangMasukController as AdminBarangMasukController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DiskonController as AdminDiskonController;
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
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/kasir', [AdminKasirController::class, 'index'])->name('admin.kasir.index');
Route::post('/admin/kasir', [AdminKasirController::class, 'store'])->name('admin.kasir.store');
Route::put('/admin/kasir/{kasir}', [AdminKasirController::class, 'update'])->name('admin.kasir.update');
Route::delete('/admin/kasir/{kasir}', [AdminKasirController::class, 'destroy'])->name('admin.kasir.destroy');

Route::get('/admin/kategori', [AdminKategoriController::class, 'index'])->name('admin.kategori.index');
Route::post('/admin/kategori', [AdminKategoriController::class, 'store'])->name('admin.kategori.store');
Route::put('/admin/kategori/{kategori}', [AdminKategoriController::class, 'update'])->name('admin.kategori.update');
Route::delete('/admin/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->name('admin.kategori.destroy');

Route::get('/admin/barang', [AdminBarangController::class, 'index'])->name('admin.barang.index');
Route::post('/admin/barang', [AdminBarangController::class, 'store'])->name('admin.barang.store');
Route::put('/admin/barang/{barang}', [AdminBarangController::class, 'update'])->name('admin.barang.update');
Route::delete('/admin/barang/{barang}', [AdminBarangController::class, 'destroy'])->name('admin.barang.destroy');

Route::get('/admin/diskon', [AdminDiskonController::class, 'index'])->name('admin.diskon.index');
Route::post('/admin/diskon', [AdminDiskonController::class, 'store'])->name('admin.diskon.store');
Route::put('/admin/diskon/{diskon}', [AdminDiskonController::class, 'update'])->name('admin.diskon.update');
Route::delete('/admin/diskon/{diskon}', [AdminDiskonController::class, 'destroy'])->name('admin.diskon.destroy');

Route::get('/admin/barang-masuk', [AdminBarangMasukController::class, 'index'])->name('admin.barang_masuk.index');
Route::post('/admin/barang-masuk', [AdminBarangMasukController::class, 'store'])->name('admin.barang_masuk.store');

Route::get('/admin/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan.index');

// Daftar Kasbon (Admin & Kasir)
Route::get('/kasbon', [KasbonController::class, 'index'])->name('kasbon.index');
Route::post('/kasbon/{penjualan}/lunasi', [KasbonController::class, 'lunasi'])->name('kasbon.lunasi');

// Halaman Kasir
Route::get('/kasir/pos', [PosController::class, 'index'])->name('kasir.pos');
Route::post('/kasir/pos/transaksi', [PosController::class, 'store'])->name('kasir.pos.store');
Route::get('/kasir/struk/{penjualan}', [PosController::class, 'struk'])->name('kasir.struk');
Route::get('/kasir/barang', [KasirBarangController::class, 'index'])->name('kasir.barang');
Route::get('/kasir/riwayat', [RiwayatController::class, 'index'])->name('kasir.riwayat');
