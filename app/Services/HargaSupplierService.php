<?php

namespace App\Services;

use App\Models\Bahan;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class HargaSupplierService
{
    // Mengambil daftar harga terbaru dari API Supplier (/harga-bahan)
    // dan menyinkronkannya ke tabel `bahan` berdasarkan nama bahan
    public function sinkronHarga(): array
    {
        $baseUrl = rtrim((string) config('services.supplier.url'), '/');
        $apiKey  = (string) config('services.supplier.key');
        $header  = (string) config('services.supplier.header', 'X-API-Key');
        $timeout = (int) config('services.supplier.timeout', 5);

        if ($baseUrl === '' || $apiKey === '') {
            throw new Exception('Konfigurasi URL atau API Key Supplier belum lengkap di file .env.');
        }

        // Panggil endpoint GET /harga-bahan menggunakan header autentikasi X-API-Key
        $response = Http::withHeaders([
                $header => $apiKey,
            ])
            ->acceptJson()
            ->timeout($timeout)
            ->retry(2, 500)
            ->get($baseUrl . '/harga-bahan');

        if ($response->failed()) {
            throw new Exception('Gagal terhubung ke API Supplier (HTTP ' . $response->status() . ').');
        }

        $payload    = $response->json();
        $daftarItem = $payload['data'] ?? $payload;

        if (!is_array($daftarItem)) {
            throw new Exception('Format respons JSON dari API Supplier tidak valid.');
        }

        $diperbarui = 0;
        $dilewati   = 0;

        // Sinkronisasi harga_per_satuan ke database secara atomik
        DB::transaction(function () use ($daftarItem, &$diperbarui, &$dilewati) {
            foreach ($daftarItem as $item) {
                $namaBahan = trim((string) ($item['nama'] ?? ''));
                $hargaBaru = $item['harga_per_satuan'] ?? null;

                // Lewati jika nama kosong atau harga tidak valid
                if ($namaBahan === '' || !is_numeric($hargaBaru) || $hargaBaru < 0) {
                    $dilewati++;
                    continue;
                }

                // Cari data bahan baku berdasarkan nama (case-insensitive)
                $bahan = Bahan::whereRaw('LOWER(nama) = ?', [strtolower($namaBahan)])->first();

                if (!$bahan) {
                    $dilewati++;
                    continue;
                }

                // Perbarui harga acuan supplier dan timestamp sinkronisasi terakhir
                $bahan->update([
                    'hargaAcuan'        => (float) $hargaBaru,
                    'tanggalHargaAcuan' => now(),
                ]);

                $diperbarui++;
            }
        });

        return [
            'diperbarui' => $diperbarui,
            'dilewati'   => $dilewati,
        ];
    }
}