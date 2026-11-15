<?php

use App\Http\Controllers\AuthController;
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
            : 'kasir.dashboard'
    );
});

// Rute tamu (belum login)
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.proses');
});

// Rute wajib login (hak akses berhasil login)
Route::middleware('auth')->group(function () {

    // Logout dan ganti password
    Route::controller(AuthController::class)->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::get('/ganti-password', 'showChangePassword')->name('password.change.form');
        Route::post('/ganti-password', 'updatePassword')->name('password.change.update');
    });

    // Area Manajer
    Route::middleware('role:Manajer')->prefix('manajer')->name('manajer.')->group(function () {
        Route::get('/dashboard', fn () => 'Dashboard Manajer (' . Auth::user()->username . ')')->name('dashboard');
        Route::post('/harga-supplier/sinkron', [SupplierController::class, 'sinkron'])->name('supplier.sinkron');
    });

    // Area Kasir
    Route::middleware('role:Kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', fn () => 'Dashboard Kasir (' . Auth::user()->username . ')')->name('dashboard');
    });
});