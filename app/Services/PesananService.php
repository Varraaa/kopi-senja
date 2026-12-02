<?php

namespace App\Services;

use App\Models\Bahan;
use App\Models\ItemPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\PesananBahan;
use App\Models\User;
use App\Support\HappyHour;
use App\Support\UkuranMinuman;
use Illuminate\Support\Facades\DB;

class PesananService
{
    // Membuat pesanan baru, validasi stok resep, hitung pajak, dan potong stok secara atomik
    public function buatPesanan(int $idUser, int $nomorMeja, string $metodeBayar, array $items): array
    {
        return DB::transaction(function () use ($idUser, $nomorMeja, $metodeBayar, $items) {
            // Pelanggan (APK) hanya boleh punya satu pesanan berstatus Baru.
            // Baris user dikunci agar dua permintaan bersamaan tidak lolos keduanya.
            $pembuat = User::where('id_user', $idUser)->lockForUpdate()->first();
            if ($pembuat && $pembuat->role === 'Pelanggan'
                && Pesanan::where('id_user', $idUser)->where('status', 'Baru')->exists()) {
                return [
                    'sukses' => false,
                    'kode'   => 'PESANAN_BARU_ADA',
                    'pesan'  => 'Anda masih memiliki pesanan berstatus Baru. Tunggu hingga diproses sebelum memesan lagi.',
                    'kurang' => [],
                ];
            }

            $menuIds = collect($items)->pluck('id_menu')->unique()->all();
            $menus   = Menu::with(['resep.bahan'])
                ->whereIn('id_menu', $menuIds)
                ->get()
                ->keyBy('id_menu');

            $waktu          = now();   // satu waktu untuk cek happy hour dan dibuatPada
            $kebutuhanBahan = [];
            $subtotal       = 0;
            $subtotalMinuman = 0;

            // Hitung subtotal & akumulasi total kebutuhan tiap bahan baku
            foreach ($items as $item) {
                $menu = $menus->get($item['id_menu']);

                if (!$menu || !$menu->aktif || $menu->resep->isEmpty()) {
                    return [
                        'sukses' => false,
                        'kode'   => 'MENU_TIDAK_VALID',
                        'pesan'  => 'Terdapat menu yang nonaktif atau belum memiliki resep.',
                        'kurang' => [],
                    ];
                }

                // O1: ukuran porsi (default Reguler). Large hanya untuk kategori Minuman.
                $ukuran = $item['ukuran'] ?? UkuranMinuman::REGULER;

                if ($ukuran === UkuranMinuman::LARGE && $menu->kategori !== HappyHour::KATEGORI) {
                    return [
                        'sukses' => false,
                        'kode'   => 'UKURAN_TIDAK_VALID',
                        'pesan'  => 'Ukuran Large hanya tersedia untuk kategori Minuman.',
                        'kurang' => [],
                    ];
                }

                // Harga satu porsi sudah termasuk tambahan Large (+Rp5.000)
                $hargaItem = UkuranMinuman::harga($menu->hargaJual, $ukuran);
                $subtotal += $hargaItem * $item['qty'];

                if ($menu->kategori === HappyHour::KATEGORI) {
                    $subtotalMinuman += $hargaItem * $item['qty'];   // diskon O2 dihitung dari harga item termasuk ukuran
                }

                // Menjumlahkan kebutuhan setiap bahan baku dari semua item pesanan (butir inti 4)
                foreach ($menu->resep as $resep) {
                    $idBahan = $resep->id_bahan;
                    // g/ml x 1,5 untuk Large; pcs tetap
                    $takaran = UkuranMinuman::takaran($resep->takaran, $resep->bahan?->satuanDasar, $ukuran);
                    $kebutuhanBahan[$idBahan] = ($kebutuhanBahan[$idBahan] ?? 0) + ($takaran * $item['qty']);
                }
            }

            // Kunci stok bahan di DB & cek apakah mencukupi
            $stokBahanDb = Bahan::whereIn('id_bahan', array_keys($kebutuhanBahan))
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            $bahanKurang = [];

            // Membandingkan total kebutuhan satu bahan baku dari semua item pesanan dengan stok bahan itu (butir inti 4)
            foreach ($kebutuhanBahan as $idBahan => $dibutuhkan) {
                $bahan    = $stokBahanDb->get($idBahan);
                $tersedia = $bahan ? $bahan->stok : 0;

                if ($tersedia < $dibutuhkan) {
                    $bahanKurang[] = [
                        'nama'       => $bahan->nama ?? 'Bahan #' . $idBahan,
                        'dibutuhkan' => $dibutuhkan,
                        'tersedia'   => $tersedia,
                        'selisih'    => $tersedia - $dibutuhkan,
                        'satuan'     => $bahan->satuanDasar ?? '',
                    ];
                }
            }

            // Menolak transaksi dan melaporkan bahan yang kurang (butir inti 4)
            if (!empty($bahanKurang)) {
                return [
                    'sukses' => false,
                    'kode'   => 'STOK_KURANG',
                    'pesan'  => 'Stok bahan baku tidak mencukupi untuk pesanan ini.',
                    'kurang' => $bahanKurang,
                ];
            }

            // O2 Happy hour (14.00 s/d sebelum 16.00 WIB): diskon 20% untuk kategori Minuman.
            // Service 5% dan pajak 10% dihitung dari subtotal setelah diskon.
            // (Butir inti 7)
            $tagihan = HappyHour::hitungTagihan($subtotal, $subtotalMinuman, HappyHour::aktif($waktu));

            // Simpan data utama pesanan (butir inti 7)
            $pesanan = Pesanan::create([
                'id_user'       => $idUser,
                'nomorMeja'     => $nomorMeja,
                'metodeBayar'   => $metodeBayar,
                'status'        => 'Baru',
                'subtotal'      => $tagihan['subtotal'],
                'diskon'        => $tagihan['diskon'],
                'serviceCharge' => $tagihan['serviceCharge'],
                'pajak'         => $tagihan['pajak'],
                'total'         => $tagihan['total'],
                'dibuatPada'    => $waktu,
            ]);

            // Simpan rincian item menu yang dipesan
            foreach ($items as $item) {
                $menu = $menus->get($item['id_menu']);

                $ukuran = $item['ukuran'] ?? UkuranMinuman::REGULER;

                // (butir inti 7)
                ItemPesanan::create([
                    'id_pesanan'         => $pesanan->id_pesanan,
                    'id_menu'            => $menu->id_menu,
                    'jumlahPorsi'        => $item['qty'],
                    'ukuran'             => $ukuran,
                    'hargaJualSaatPesan' => UkuranMinuman::harga($menu->hargaJual, $ukuran),   // snapshot sudah +5.000
                ]);
            }

            // Potong stok fisik bahan & catat riwayat ke pesanan_bahan
            foreach ($kebutuhanBahan as $idBahan => $jumlahTerpotong) {
                $bahan = $stokBahanDb->get($idBahan);
                $bahan->decrement('stok', $jumlahTerpotong);

                PesananBahan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_bahan'   => $idBahan,
                    'jumlah'     => $jumlahTerpotong,
                ]);
            }

            return [
                'sukses'  => true,
                'pesanan' => $pesanan,
            ];
        });
    }

    // Ubah status pesanan sesuai urutan: Baru -> Diproses -> Selesai
    public function ubahStatus(Pesanan $pesanan, string $statusBaru): bool
    {
        $transisiValid = ($pesanan->status === 'Baru' && $statusBaru === 'Diproses')
            || ($pesanan->status === 'Diproses' && $statusBaru === 'Selesai');

        if (!$transisiValid) { // jika ada request dari baru ke selesai
            return false;
        }

        $pesanan->update(['status' => $statusBaru]);

        return true;
    }

    // Batalkan pesanan berstatus 'Baru' dan kembalikan stok bahan otomatis
    public function batalkanPesanan(Pesanan $pesanan): bool
    {
        if ($pesanan->status !== 'Baru') {
            return false;
        }

        return DB::transaction(function () use ($pesanan) {
            // Kunci baris pesanan untuk cegah pembatalan ganda
            $lockedPesanan = Pesanan::with('bahanTerpotong')
                ->where('id_pesanan', $pesanan->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPesanan->status !== 'Baru') {
                return false;
            }

            // Kembalikan stok tiap bahan yang terpotong
            foreach ($lockedPesanan->bahanTerpotong as $logBahan) {
                $bahan = Bahan::where('id_bahan', $logBahan->id_bahan)
                    ->lockForUpdate()
                    ->first();

                if ($bahan) {
                    $bahan->increment('stok', $logBahan->jumlah);
                }
            }

            // Update status pesanan menjadi Dibatalkan
            $lockedPesanan->update([
                'status'         => 'Dibatalkan',
                'dibatalkanPada' => now(),
            ]);

            return true;
        });
    }
}