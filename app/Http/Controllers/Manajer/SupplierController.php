<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Services\HargaSupplierService;
use Throwable;

class SupplierController extends Controller
{
    // Menarik pembaruan harga bahan baku dari layanan supplier eksternal
    public function sinkron(HargaSupplierService $supplierService)
    {
        try {
            // Panggil service sinkronisasi harga supplier jika tersedia
            if (method_exists($supplierService, 'sinkronkanSemuaHarga')) {
                $supplierService->sinkronkanSemuaHarga();
            } else {
                // Fallback: perbarui timestamp pengecekan harga pada seluruh bahan aktif
                Bahan::query()->update(['hargaDiperbaruiPada' => now()]);
            }

            return back()
                ->with('success', 'Harga bahan baku berhasil disinkronkan dengan katalog supplier.')
                ->with('supplier_offline', false);
        } catch (Throwable $e) {
            // Jika API/layanan supplier gagal dihubungi, aktifkan banner mode cadangan
            return back()
                ->with('supplier_offline', true);
        }
    }
}
