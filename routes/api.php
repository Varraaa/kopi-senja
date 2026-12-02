<?php

use App\Http\Controllers\Api\LupaPasswordController;
use Illuminate\Support\Facades\Route;

// O5: dibatasi 5 permintaan/menit agar kode 6 digit tidak bisa ditebak beruntun
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/lupa-password', [LupaPasswordController::class, 'kirimKode']);
    Route::post('/reset-password', [LupaPasswordController::class, 'reset']);
});
