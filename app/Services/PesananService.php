<?php

namespace App\Services;

use App\Models\Bahan;
use App\Models\ItemPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\PesananBahan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PesananService
{
    // Membuat pesanan baru, validasi stok resep, hitung pajak, dan potong stok secara atomik
    public function buatPesanan(int $idUser, int $nomorMeja, string $metodeBayar, array $items): array
    {
        return DB::transaction(function () use ($idUser, $nomorMeja, $metodeBayar, $items) {
            $menuIds = collect($items)->pluck('id_menu')->unique()->all();
            $menus   = Menu::with(['resep.bahan'])
                ->whereIn('id_menu', $menuIds)
                ->get()
                ->keyBy('id_menu');

            $kebutuhanBahan = [];
            $subtotal       = 0;

            // Hitung subtotal & akumulasi total kebutuhan tiap bahan baku
            foreach ($items as $item) {
                $menu = $menus->get($item['id_menu']);

                if (!$menu || !$menu->aktif || $menu->resep->isEmpty()) {
                    return [
                        'sukses' => false,
                        'pesan'  => 'Terdapat menu yang nonaktif atau belum memiliki resep.',
                        'kurang' => [],
                    ];
                }

                $subtotal += $menu->hargaJual * $item['qty'];

                foreach ($menu->resep as $resep) {
                    $idBahan = $resep->id_bahan;
                    $kebutuhanBahan[$idBahan] = ($kebutuhanBahan[$idBahan] ?? 0) + ($resep->takaran * $item['qty']);
                }
            }

            // Kunci stok bahan di DB & cek apakah mencukupi
            $stokBahanDb = Bahan::whereIn('id_bahan', array_keys($kebutuhanBahan))
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            $bahanKurang = [];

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

            // Batalkan transaksi jika ada bahan baku yang kurang
            if (!empty($bahanKurang)) {
                return [
                    'sukses' => false,
                    'pesan'  => 'Stok bahan baku tidak mencukupi untuk pesanan ini.',
                    'kurang' => $bahanKurang,
                ];
            }

            // Hitung Service Charge (5%), Pajak PB1 (10%), & Total Akhir
            $serviceCharge = round($subtotal * 0.05, 2);
            $pajak         = round(($subtotal + $serviceCharge) * 0.10, 2);
            $total         = $subtotal + $serviceCharge + $pajak;

            // Simpan data utama pesanan
            $pesanan = Pesanan::create([
                'id_user'       => $idUser,
                'nomorMeja'     => $nomorMeja,
                'metodeBayar'   => $metodeBayar,
                'status'        => 'Baru',
                'subtotal'      => $subtotal,
                'serviceCharge' => $serviceCharge,
                'pajak'         => $pajak,
                'total'         => $total,
                'dibuatPada'    => now(),
            ]);

            // Simpan rincian item menu yang dipesan
            foreach ($items as $item) {
                $menu = $menus->get($item['id_menu']);

                ItemPesanan::create([
                    'id_pesanan'         => $pesanan->id_pesanan,
                    'id_menu'            => $menu->id_menu,
                    'jumlahPorsi'        => $item['qty'],
                    'hargaJualSaatPesan' => $menu->hargaJual,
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

        if (!$transisiValid) {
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
            $updateData = ['status' => 'Dibatalkan'];
            if (Schema::hasColumn('pesanan', 'dibatalkanPada')) {
                $updateData['dibatalkanPada'] = now();
            }

            $lockedPesanan->update($updateData);

            return true;
        });
    }
}