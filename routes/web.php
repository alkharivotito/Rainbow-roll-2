<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ManajerController;

// Public & Auth
Route::get('/', [PelangganController::class, 'katalog'])->name('katalog');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Cetak Struk (Bisa diakses Pelanggan, Kasir, Manajer)
Route::get('/transaksi/{id}/struk', [PelangganController::class, 'cetakStruk'])
    ->name('transaksi.struk')
    ->middleware('auth');

// Route Pelanggan
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->group(function () {
    Route::get('/produk/{id}', [PelangganController::class, 'detailProduk'])->name('pelanggan.produk');
    Route::post('/pesan', [PelangganController::class, 'buatPesanan'])->name('pelanggan.pesan');
    Route::get('/pesanan-saya', [PelangganController::class, 'pesananSaya'])->name('pelanggan.pesanan');
    Route::get('/pesanan/{id}', [PelangganController::class, 'detailPesanan'])->name('pelanggan.pesanan.detail');
});

// Route Kasir
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/pesanan', [KasirController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/create', [KasirController::class, 'create'])->name('pesanan.create');
    Route::post('/pesanan', [KasirController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{id}', [KasirController::class, 'show'])->name('pesanan.show');
    Route::put('/pesanan/{id}', [KasirController::class, 'update'])->name('pesanan.update');
});

// Route Manajer
Route::middleware(['auth', 'role:manager'])->prefix('manajer')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManajerController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan/pdf', [ManajerController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/export-excel', [ManajerController::class, 'exportExcel'])->name('laporan.excel');

    // CRUD Produk
    Route::get('/produk', [ManajerController::class, 'index'])->name('produk.index');
    Route::post('/produk', [ManajerController::class, 'store'])->name('produk.store');
    Route::put('/produk/{id}', [ManajerController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ManajerController::class, 'destroy'])->name('produk.destroy');

    // Kelola Pengguna
    Route::get('/users', [ManajerController::class, 'users'])->name('users.index');
    Route::post('/users', [ManajerController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [ManajerController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [ManajerController::class, 'destroyUser'])->name('users.destroy');
});