<?php

namespace Database\Seeders;

use App\Models\Bahan;
use Illuminate\Database\Seeder;

class BahanSeeder extends Seeder
{
    public function run(): void
    {
        $daftarBahan = [
            [
                'nama'                => 'Biji Kopi Arabika',
                'satuanDasar'         => 'g',
                'stok'                => 450, // Sengaja dibuat <= batasMinimum untuk tes alert menipis
                'batasMinimum'        => 1000,
                'hargaPerSatuanDasar' => 280,
                'hargaDiperbaruiPada' => now(),
            ],
            [
                'nama'                => 'Susu Segar UHT',
                'satuanDasar'         => 'ml',
                'stok'                => 1200, // Menipis
                'batasMinimum'        => 3000,
                'hargaPerSatuanDasar' => 22,
                'hargaDiperbaruiPada' => now(),
            ],
            [
                'nama'                => 'Gelas Plastik 16oz',
                'satuanDasar'         => 'pcs',
                'stok'                => 18, // Menipis
                'batasMinimum'        => 50,
                'hargaPerSatuanDasar' => 450,
                'hargaDiperbaruiPada' => now(),
            ],
            [
                'nama'                => 'Sirup Karamel',
                'satuanDasar'         => 'ml',
                'stok'                => 2500,
                'batasMinimum'        => 1000,
                'hargaPerSatuanDasar' => 85,
                'hargaDiperbaruiPada' => now(),
            ],
            [
                'nama'                => 'Bubuk Matcha',
                'satuanDasar'         => 'g',
                'stok'                => 1800,
                'batasMinimum'        => 500,
                'hargaPerSatuanDasar' => 320,
                'hargaDiperbaruiPada' => now(),
            ],
            [
                'nama'                => 'Gula Pasir Cair',
                'satuanDasar'         => 'ml',
                'stok'                => 4000,
                'batasMinimum'        => 1500,
                'hargaPerSatuanDasar' => 18,
                'hargaDiperbaruiPada' => now(),
            ],
            [
                'nama'                => 'Tutup Gelas Datar',
                'satuanDasar'         => 'pcs',
                'stok'                => 320,
                'batasMinimum'        => 100,
                'hargaPerSatuanDasar' => 150,
                'hargaDiperbaruiPada' => now(),
            ],
        ];

        foreach ($daftarBahan as $bahan) {
            Bahan::updateOrCreate(
                ['nama' => $bahan['nama']],
                $bahan
            );
        }
    }
}