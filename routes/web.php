<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Kasir\AntreanController;
use App\Http\Controllers\Kasir\PesananController;
use App\Http\Controllers\Kasir\ResetPelangganController;
use App\Http\Controllers\Manajer\BahanController;
use App\Http\Controllers\Manajer\DashboardController;
use App\Http\Controllers\Manajer\MenuController;
use App\Http\Controllers\Manajer\PenyesuaianStokController;
use App\Http\Controllers\Manajer\StokMasukController;
use App\Http\Controllers\Manajer\SupplierController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama: arahkan sesuai status login dan peran
Route::get('/', function () {
    if (! Auth::check()) {
        return to_route('login');
    }

    return to_route(
        strtolower(Auth::user()->role) === 'manajer'
            ? 'manajer.dashboard'
            : 'kasir.pesanan.create'
    );
});

// Rute tamu (belum login)
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->middleware('throttle:4,1')->name('login.proses');
});

// Rute wajib login (hak akses berhasil login)
Route::middleware('auth')->group(function () {
    // BERLAKU UNTUK MANAJER & KASIR
    // Logout dan ganti password
    Route::controller(AuthController::class)->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::get('/ganti-password', [AuthController::class, 'showChangePassword'])->name('password.change.form');
        Route::post('/ganti-password', [AuthController::class, 'updatePassword'])->name('password.change.update');
    });

    // Area Manajer
    Route::middleware('role:Manajer')->prefix('manajer')->name('manajer.')->group(function () {
        // Dashboard & Laporan
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/harga-supplier/sinkron', [SupplierController::class, 'sinkron'])->name('supplier.sinkron');

        // Menu dan resep
        Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
        Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
        Route::put('/menu/{menu}', [MenuController::class, 'update'])->name('menu.update');
        Route::post('/menu/{menu}/resep', [MenuController::class, 'simpanResep'])->name('menu.resep.simpan');
        Route::delete('/menu/{menu}/resep/{bahan}', [MenuController::class, 'hapusResep'])->name('menu.resep.hapus');

        // Bahan baku & batas minimum
        Route::get('/bahan', [BahanController::class, 'index'])->name('bahan.index');
        Route::post('/bahan', [BahanController::class, 'store'])->name('bahan.store');
        Route::patch('/bahan/{id}/batas-minimum', [BahanController::class, 'updateBatasMinimum'])->name('bahan.batas-minimum');

        // Stok Masuk
        Route::get('/stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk.index');
        Route::post('/stok-masuk', [StokMasukController::class, 'store'])->name('stok-masuk.store');

        // O3: Penyesuaian stok (rusak / opname)
        Route::get('/penyesuaian-stok', [PenyesuaianStokController::class, 'index'])->name('penyesuaian-stok.index');
        Route::post('/penyesuaian-stok', [PenyesuaianStokController::class, 'store'])->name('penyesuaian-stok.store');
    });

    // Area Kasir
    Route::middleware('role:Kasir')->prefix('kasir')->name('kasir.')->group(function () {
        // Buat pesanan
        Route::get('/pesanan/buat', [PesananController::class, 'create'])->name('pesanan.create');
        Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
        Route::get('/pesanan/{pesanan}/struk', [PesananController::class, 'struk'])->name('pesanan.struk');

        // Antrean pesanan
        Route::get('/antrean', [AntreanController::class, 'index'])->name('antrean.index');
        Route::patch('/antrean/{pesanan}/status', [AntreanController::class, 'updateStatus'])->name('antrean.status');
        Route::patch('/antrean/{pesanan}/batalkan', [AntreanController::class, 'batalkan'])->name('antrean.batalkan');

        // Reset Password Pelanggan
        Route::get('/reset-pelanggan', [ResetPelangganController::class, 'index'])->name('reset-pelanggan.index');
        Route::patch('/reset-pelanggan/{user}/reset', [ResetPelangganController::class, 'reset'])->name('reset-pelanggan.reset');
        // O5: staf mengisi email pelanggan
        Route::patch('/reset-pelanggan/{user}/email', [ResetPelangganController::class, 'ubahEmail'])->name('reset-pelanggan.email');
    });
});
