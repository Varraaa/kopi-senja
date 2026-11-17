<?php

namespace Database\Seeders;

use App\Models\Bahan;
use App\Support\CsvImpor;
use Illuminate\Database\Seeder;
use RuntimeException;


class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $baris = CsvImpor::baca(database_path('data/seed_stok_demo.csv'));

        foreach ($baris as $r) {
            $bahan = Bahan::all()->first(
                fn ($b) => CsvImpor::kunci($b->nama) === CsvImpor::kunci($r['nama_bahan'])
            );

            if (! $bahan) {
                throw new RuntimeException("Bahan \"{$r['nama_bahan']}\" belum ada. Jalankan dulu: php artisan impor:data-awal");
            }

            $satuan = CsvImpor::satuan($r['satuan']);
            $jumlah = CsvImpor::angka($r['jumlah']);

            if ($satuan === null || $jumlah === null || $satuan[0] !== $bahan->satuanDasar) {
                throw new RuntimeException("Data demo untuk \"{$bahan->nama}\" tidak valid.");
            }

            // 0,3 liter x 1000 = 300 ml (satuan dasar bahan)
            $bahan->update(['stok' => round($jumlah * $satuan[1], 4)]);

            $this->command?->info("Stok {$bahan->nama} diatur menjadi " . (float) $bahan->stok . " {$bahan->satuanDasar}.");
        }
    }
}
