<?php

namespace App\Console\Commands;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;
use App\Support\CsvImpor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;


//  Impor data awal CSV (bahan -> menu -> resep) sekaligus membersihkannya
class ImporDataAwal extends Command
{
    protected $signature = 'impor:data-awal
                            {--path=database/data : Folder berisi bahan.csv, menu.csv, resep.csv}
                            {--dry-run : Simulasi saja, tidak menyimpan ke database}';

    protected $description = 'Impor dan bersihkan data awal CSV (bahan, menu, resep)';

    private array $lap = [
        'bahan_baru'   => 0,
        'bahan_ada'    => 0,
        'konversi'     => [],   // baris tabel: bahan, stok, harga
        'bahan_tolak'  => [],
        'menu_baru'    => 0,
        'menu_ada'     => 0,
        'menu_kategori' => 0,
        'menu_tolak'   => [],
        'resep_masuk'  => 0,
        'resep_koreksi' => [],  // salah ketik yang dicocokkan
        'resep_lewat'  => [],   // tidak diimpor
    ];

    public function handle(): int
    {
        $folder = base_path($this->option('path'));
        $dry    = (bool) $this->option('dry-run');

        try {
            $bahanCsv = CsvImpor::baca("{$folder}/bahan.csv");
            $menuCsv  = CsvImpor::baca("{$folder}/menu.csv");
            $resepCsv = CsvImpor::baca("{$folder}/resep.csv");
        } catch (\RuntimeException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $this->info($dry ? 'MODE SIMULASI (tidak ada yang disimpan)' : 'Mengimpor data awal...');

        // Buka transaksi database
        // Satu transaksi data csv (menyimpan): gagal di tengah jalan = semuanya dibatalkan
        DB::beginTransaction();
        try {
            $this->imporBahan($bahanCsv);
            $petaMenu = $this->imporMenu($menuCsv);
            $this->imporResep($resepCsv, $petaMenu);

            $tanpaResep = Menu::doesntHave('resep')->pluck('nama')->all();

            // Jika mode simulasi, dibatalkan. Jika mode impor, disimpan permanen.
            $dry ? DB::rollBack() : DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Impor dibatalkan: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->laporan($tanpaResep, $dry);

        return self::SUCCESS;
    }

    // BAHAN: satuan diseragamkan ke g / ml / pcs 
    private function imporBahan(array $rows): void
    {
        $ada = [];
        foreach (Bahan::all() as $b) {
            $ada[CsvImpor::kunci($b->nama)] = true;
        }

        foreach ($rows as $r) {
            $no   = $r['_baris'];
            $nama = CsvImpor::rapikan($r['nama_bahan'] ?? '');

            if ($nama === '') {
                $this->lap['bahan_tolak'][] = "baris {$no}: nama kosong";
                continue;
            }

            // Nama bahan tidak boleh ganda (besar/kecil dan spasi tepi dianggap sama)
            $kunci = CsvImpor::kunci($nama);
            if (isset($ada[$kunci])) {
                $this->lap['bahan_ada']++;
                continue;
            }

            $satuan = CsvImpor::satuan($r['satuan'] ?? '');
            $stok   = CsvImpor::angka($r['stok_awal'] ?? '');
            $harga  = CsvImpor::angka($r['harga_per_satuan'] ?? '');

            if ($satuan === null || $stok === null || $harga === null) {
                $this->lap['bahan_tolak'][] = "baris {$no} ({$nama}): satuan/stok/harga tidak valid";
                continue;
            }

            [$dasar, $faktor] = $satuan;

            // Stok dan harga diubah ke satuan dasar: 5 kg -> 5000 g ; Rp180.000/kg -> Rp180/g
            $stokDasar  = round($stok * $faktor, 4);
            $hargaDasar = round($harga / $faktor, 4);

            Bahan::create([
                'nama'                => $nama,
                'satuanDasar'         => $dasar,
                'stok'                => $stokDasar,
                'batasMinimum'        => 0,                 // batas minimum awal 0
                'hargaPerSatuanDasar' => $hargaDasar,
                'hargaDiperbaruiPada' => now(),
            ]);

            $ada[$kunci] = true;
            $this->lap['bahan_baru']++;
            $this->lap['konversi'][] = [
                $nama,
                "{$r['stok_awal']} {$r['satuan']} -> " . $this->angka($stokDasar) . " {$dasar}",
                'Rp' . $this->angka($harga) . "/{$r['satuan']} -> Rp" . $this->angka($hargaDasar) . "/{$dasar}",
            ];
        }
    }

    //  2. MENU 
    // Kembalian: peta kode CSV -> id_menu (dipakai untuk resep)
    private function imporMenu(array $rows): array
    {
        $ada = [];
        foreach (Menu::all() as $m) {
            $ada[CsvImpor::kunci($m->nama)] = $m->id_menu;
        }

        $peta = [];

        foreach ($rows as $r) {
            $no    = $r['_baris'];
            $kode  = strtoupper(trim($r['kode'] ?? ''));
            $nama  = CsvImpor::rapikan($r['nama_menu'] ?? '');
            $harga = CsvImpor::angka($r['harga_jual'] ?? '');

            if ($nama === '' || $harga === null) {
                $this->lap['menu_tolak'][] = "baris {$no}: nama/harga tidak valid";
                continue;
            }

            // Kategori dicocokkan ke master (Minuman/Makanan); dipakai fitur O2 happy hour
            $kategori = collect(Menu::KATEGORI)->first(
                fn ($k) => CsvImpor::kunci($k) === CsvImpor::kunci($r['kategori'] ?? '')
            );

            $kunci = CsvImpor::kunci($nama);
            if (isset($ada[$kunci])) {
                $id = $ada[$kunci];
                // Menu lama yang kategorinya masih kosong ikut dilengkapi
                if ($kategori && Menu::where('id_menu', $id)->whereNull('kategori')->update(['kategori' => $kategori])) {
                    $this->lap['menu_kategori']++;
                }
                $this->lap['menu_ada']++;
            } else {
                $menu = Menu::create(['nama' => $nama, 'kategori' => $kategori, 'hargaJual' => $harga, 'aktif' => true]);
                $id = $menu->id_menu;
                $ada[$kunci] = $id;
                $this->lap['menu_baru']++;
            }

            if ($kode !== '') {
                $peta[$kode] = $id;
            }
        }

        return $peta;
    }

    // RESEP: salah ketik dicocokkan, bahan tak dikenal dilewati 
    private function imporResep(array $rows, array $petaMenu): void
    {
        $bahanDb  = Bahan::all()->keyBy('id_bahan');
        $kandidat = $bahanDb->pluck('nama', 'id_bahan')->all();

        foreach ($rows as $r) {
            $no       = $r['_baris'];
            $kode     = strtoupper(trim($r['kode_menu'] ?? ''));
            $namaCsv  = CsvImpor::rapikan($r['nama_bahan'] ?? '');
            $takaran  = CsvImpor::angka($r['takaran'] ?? '');
            $satuan   = CsvImpor::satuan($r['satuan'] ?? '');

            if (! isset($petaMenu[$kode])) {
                $this->lap['resep_lewat'][] = "baris {$no}: menu {$kode} tidak ada";
                continue;
            }
            if ($takaran === null || $takaran <= 0 || $satuan === null) {
                $this->lap['resep_lewat'][] = "baris {$no} ({$kode} {$namaCsv}): takaran/satuan tidak valid";
                continue;
            }

            $cocok = CsvImpor::cocokkan($namaCsv, $kandidat);

            // Bahan sama sekali tidak terdaftar -> tidak diimpor
            if ($cocok['id'] === null) {
                $this->lap['resep_lewat'][] = "{$kode}: \"{$namaCsv}\" tidak terdaftar di bahan.csv (terdekat \"{$cocok['terdekat']}\" "
                    . round($cocok['skor']) . '%), tidak diimpor';
                continue;
            }

            $bahan = $bahanDb[$cocok['id']];
            [$dasar, $faktor] = $satuan;

            if ($dasar !== $bahan->satuanDasar) {
                $this->lap['resep_lewat'][] = "{$kode}: satuan \"{$r['satuan']}\" tidak sesuai satuan dasar {$bahan->nama} ({$bahan->satuanDasar})";
                continue;
            }

            if ($cocok['cara'] === 'mirip') {
                $this->lap['resep_koreksi'][] = "{$kode}: \"{$namaCsv}\" -> \"{$bahan->nama}\" (" . round($cocok['skor']) . '% mirip)';
            }

            // Tabel resep berkunci gabungan, jadi memakai query langsung
            $jumlah = round($takaran * $faktor, 4);
            $baris  = Resep::where('id_menu', $petaMenu[$kode])->where('id_bahan', $bahan->id_bahan);

            if ($baris->exists()) {
                $baris->update(['takaran' => $jumlah]);
            } else {
                Resep::create([
                    'id_menu'  => $petaMenu[$kode],
                    'id_bahan' => $bahan->id_bahan,
                    'takaran'  => $jumlah,
                ]);
            }

            $this->lap['resep_masuk']++;
        }
    }

    // Laporan 
    private function laporan(array $tanpaResep, bool $dry): void
    {
        $l = $this->lap;

        $this->newLine();
        $this->line('<options=bold>Konversi bahan ke satuan dasar</>');
        $this->table(['Bahan', 'Stok', 'Harga'], $l['konversi']);

        $this->table(['Hasil', 'Jumlah'], [
            ['Bahan baru',                 $l['bahan_baru']],
            ['Bahan sudah ada (dilewati)', $l['bahan_ada']],
            ['Menu baru',                  $l['menu_baru']],
            ['Menu sudah ada (dilewati)',  $l['menu_ada']],
            ['Kategori menu dilengkapi',   $l['menu_kategori']],
            ['Baris resep diimpor',        $l['resep_masuk']],
            ['Nama bahan resep dikoreksi', count($l['resep_koreksi'])],
            ['Baris resep tidak diimpor',  count($l['resep_lewat'])],
        ]);

        $this->daftar('Salah ketik yang dicocokkan', $l['resep_koreksi'], 'info');
        $this->daftar('Resep tidak diimpor', $l['resep_lewat'], 'warn');
        $this->daftar('Bahan ditolak', $l['bahan_tolak'], 'warn');
        $this->daftar('Menu ditolak', $l['menu_tolak'], 'warn');
        $this->daftar('Menu belum punya resep (tidak bisa dipesan)', $tanpaResep, 'warn');

        $this->newLine();
        $this->info($dry
            ? 'Simulasi selesai. Jalankan tanpa --dry-run untuk menyimpan.'
            : 'Impor selesai. Batas minimum semua bahan = 0.');
    }

    private function daftar(string $judul, array $isi, string $gaya): void
    {
        if (empty($isi)) {
            return;
        }

        $this->newLine();
        $this->line("<options=bold>{$judul}</>");
        foreach ($isi as $baris) {
            $gaya === 'warn' ? $this->warn(" - {$baris}") : $this->line(" - {$baris}");
        }
    }

    // 5000 -> "5.000" ; 180.5 -> "180,5"
    private function angka(float $n): string
    {
        return rtrim(rtrim(number_format($n, 4, ',', '.'), '0'), ',');
    }
}
