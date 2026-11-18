<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Services\HargaSupplierService;
use Throwable;

class SupplierController extends Controller
{
    public function __construct(protected HargaSupplierService $supplierService) {}

    // Menjalankan sinkronisasi harga acuan bahan dari API Supplier
    public function sinkron()
    {
        try {
            $hasil = $this->supplierService->sinkronHarga();

            return back()->with(
                'success',
                "Sinkronisasi API Supplier berhasil: {$hasil['diperbarui']} harga bahan diperbarui, {$hasil['dilewati']} data dilewati."
            );
        } catch (Throwable $e) {
            return back()->with('error', 'Sinkronisasi gagal: ' . $e->getMessage());
        }
    }
}
