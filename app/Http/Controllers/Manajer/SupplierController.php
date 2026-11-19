<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Services\HargaSupplierService;

class SupplierController extends Controller
{
    public function __construct(protected HargaSupplierService $supplierService) {}

    // Sinkron harga bahan dari Supplier. Gagal -> harga terakhir dipakai (fallback)
    public function sinkron()
    {
        $hasil = $this->supplierService->sinkron();

        if ($hasil['status'] === 'berhasil') {
            $dilewati = count($hasil['dilewati']);

            return back()->with('success', "Sinkronisasi API Supplier berhasil: {$hasil['diperbarui']} harga bahan diperbarui, {$dilewati} data dilewati.");
        }

        return back()
            ->with('error', $hasil['pesan'])
            ->with('supplier_offline', true);
    }
}
