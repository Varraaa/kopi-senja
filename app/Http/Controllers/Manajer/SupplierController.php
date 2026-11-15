<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Services\HargaSupplierService;

class SupplierController extends Controller
{
    // Tombol "Sinkronkan Harga Supplier"
    public function sinkron(HargaSupplierService $service)
    {
        $hasil = $service->sinkron();

        return back()->with([
            'supplier_status' => $hasil['status'],   // 'berhasil' atau 'fallback'
            'supplier_pesan'  => $hasil['pesan'],
        ]);
    }
}
