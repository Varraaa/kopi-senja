<?php

namespace App\Services;

use App\Models\Bahan;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HargaSupplierService
{
    /**
     * Sinkronkan harga bahan dari Supplier.
     * Hasil: ['status' => 'berhasil'|'fallback', 'pesan' => ..., 'diperbarui' => int, 'dilewati' => array]
     */
    public function sinkron(): array
    {
        $url = rtrim((string) config('services.supplier.url'), '/');
        $key = (string) config('services.supplier.key');

        // Konfigurasi kosong -> fallback
        if ($url === '' || $key === '') {
            return $this->fallback('Konfigurasi Supplier belum diisi');
        }

        // Panggil layanan Supplier dari server (API key di header)
        try {
            $respons = Http::acceptJson()
                ->timeout(config('services.supplier.timeout'))
                ->withHeaders([config('services.supplier.header') => $key])
                ->retry(2, 200, fn ($e) => $e instanceof ConnectionException, throw: false)
                ->get($url . '/harga-bahan');
        } catch (\Throwable $e) {
            // Timeout, server mati, alamat salah
            Log::warning('Supplier tidak terhubung: ' . $e->getMessage());
            return $this->fallback('Layanan Supplier tidak dapat dihubungi');
        }

        // API key salah -> status 401
        if ($respons->status() === 401) {
            return $this->fallback('API key Supplier tidak valid');
        }
        if ($respons->failed()) {
            return $this->fallback('Layanan Supplier bermasalah (HTTP ' . $respons->status() . ')');
        }

        $hasil = $this->bacaRespons($respons->json());
        if ($hasil === null) {
            return $this->fallback('Format data Supplier tidak dikenali');
        }

        return $this->simpan($hasil['tanggal'], $hasil['items']);
    }

    // Bentuk JSON: {"diperbarui":"2026-11-01","data":[{"kode","nama","satuan_dasar","harga_per_satuan"}]}
    private function bacaRespons(mixed $json): ?array
    {
        if (! is_array($json) || ! is_array($json['data'] ?? null)) {
            return null;
        }

        try {
            $tanggal = isset($json['diperbarui']) ? Carbon::parse($json['diperbarui']) : now();
        } catch (\Throwable) {
            $tanggal = now();
        }

        $items = [];
        foreach ($json['data'] as $b) {
            $harga = $b['harga_per_satuan'] ?? null;
            if (! empty($b['nama']) && is_numeric($harga) && $harga >= 0) {
                $items[] = [
                    'nama'   => (string) $b['nama'],
                    'satuan' => (string) ($b['satuan_dasar'] ?? ''),
                    'harga'  => (float) $harga,
                ];
            }
        }

        return ['tanggal' => $tanggal, 'items' => $items];
    }

    // Simpan harga baru (satu transaksi). Bahan tidak dikenal atau satuan berbeda dilewati.
    private function simpan(Carbon $tanggal, array $items): array
    {
        $diperbarui = 0;
        $dilewati = [];

        DB::transaction(function () use ($tanggal, $items, &$diperbarui, &$dilewati) {
            foreach ($items as $item) {
                $bahan = Bahan::cariByNama($item['nama']);

                if (! $bahan || ($item['satuan'] !== '' && $bahan->satuanDasar !== $item['satuan'])) {
                    $dilewati[] = $item['nama'];
                    continue;
                }

                $bahan->perbaruiHarga($item['harga'], $tanggal);
                $diperbarui++;
            }
        });

        return [
            'status'     => 'berhasil',
            'pesan'      => "Sinkronisasi berhasil dengan harga supplier terbaru ({$diperbarui} bahan diperbarui)",
            'diperbarui' => $diperbarui,
            'dilewati'   => $dilewati,
        ];
    }

    // Layanan gagal: tidak ada harga yang diubah, tampilkan tanggal pembaruan terakhir
    private function fallback(string $sebab): array
    {
        $terakhir = Bahan::max('hargaDiperbaruiPada');
        $tanggal = $terakhir
            ? Carbon::parse($terakhir)->locale('id')->translatedFormat('d F Y')
            : 'belum pernah diperbarui';

        return [
            'status'     => 'fallback',
            'pesan'      => "{$sebab}. Sistem memakai harga terakhir (diperbarui {$tanggal}).",
            'diperbarui' => 0,
            'dilewati'   => [],
        ];
    }
}
