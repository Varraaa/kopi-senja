<?php

namespace App\Services;

use App\Models\Bahan;
use App\Support\CsvImpor;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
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
                ->withHeaders([config('services.supplier.header') => $key]) // API key di header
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
            $semua = Bahan::all();

            foreach ($items as $item) {
                $bahan = $this->cariBahan($item['nama'], $semua);

                if (! $bahan) {
                    $dilewati[] = $item['nama'];
                    continue;
                }

                // Satuan Supplier dinormalkan ke g/ml/pcs; harga ikut dikonversi (Rp/kg -> Rp/g)
                $satuan = $item['satuan'] === '' ? [$bahan->satuanDasar, 1] : CsvImpor::satuan($item['satuan']);
                if ($satuan === null || $satuan[0] !== $bahan->satuanDasar) {
                    $dilewati[] = $item['nama'];
                    continue;
                }

                $bahan->update([
                    'hargaPerSatuanDasar' => round($item['harga'] / $satuan[1], 4),
                    'hargaDiperbaruiPada' => $tanggal,
                ]);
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

    // Cocokkan nama: persis dulu, lalu kemiripan terbaik minimal 80%
    private function cariBahan(string $nama, Collection $semua): ?Bahan
    {
        $target = $this->rapikan($nama);

        foreach ($semua as $b) {
            if ($this->rapikan($b->nama) === $target) {
                return $b;
            }
        }

        $terbaik = null;
        $skorTerbaik = 0.0;
        foreach ($semua as $b) {
            similar_text($target, $this->rapikan($b->nama), $persen);
            if ($persen > $skorTerbaik) {
                $skorTerbaik = $persen;
                $terbaik = $b;
            }
        }

        return $skorTerbaik >= 80 ? $terbaik : null;
    }

    private function rapikan(string $nama): string
    {
        return preg_replace('/\s+/', ' ', mb_strtolower(trim($nama)));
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
