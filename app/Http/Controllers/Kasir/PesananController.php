<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\ItemPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\PesananBahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    // Menampilkan halaman Pesanan 
    public function create()
    {
        // Ambil semua menu beserta relasi resep & 
        $menus = Menu::with(['resep.bahan'])
            ->orderByDesc('aktif')
            ->orderBy('nama')
            ->get()
            ->map(function ($menu) {
                // Cek apakah menu punya resep dan seluruh bahannya mencukupi minimal 1 porsi
                $punyaResep = $menu->resep->isNotEmpty();
                $stokCukup = $punyaResep && $menu->resep->every(function ($r) {
                    return $r->bahan && $r->bahan->stok >= $r->takaran;
                });

                $menu->bisa_dipesan = $menu->aktif && $stokCukup;
                $menu->status_label = !$menu->aktif
                    ? 'Nonaktif'
                    : (!$stokCukup ? 'Habis' : 'Tersedia');

                return $menu;
            });

        // Hitung nomor urut pesanan berikutnya hari ini (#ORD-YYYYMMDD-XXX)
        $jumlahHariIni = Pesanan::whereDate('dibuatPada', today())->count() + 1;
        $nomorBerikutnya = '#ORD-' . now()->format('Ymd') . '-' . str_pad($jumlahHariIni, 3, '0', STR_PAD_LEFT);
        $nomorSingkat    = '#ORD-' . str_pad($jumlahHariIni, 3, '0', STR_PAD_LEFT);

        // Jika baru saja berhasil membuat pesanan, muat detailnya untuk tampilan struk cetak
        $pesananBerhasil = session('pesanan_berhasil_id')
            ? Pesanan::with(['items.menu', 'user'])->find(session('pesanan_berhasil_id'))
            : null;

        return view('kasir.pesanan.create', compact(
            'menus',
            'nomorBerikutnya',
            'nomorSingkat',
        ));
    }

    // Tampilan struk
    public function struk(Pesanan $pesanan)
    {
        $pesanan->load(['items.menu', 'user']);

        return view('kasir.pesanan.struk', compact('pesanan'));
    }

    // Memvalidasi stok bahan baku, menyimpan pesanan, dan memotong stok secara atomik
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomorMeja'          => ['required', 'integer', 'between:1,10'],
            'metodeBayar'        => ['required', 'in:Tunai,QRIS'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.id_menu'    => ['required', 'integer', 'exists:menu,id_menu'],
            'items.*.qty'        => ['required', 'integer', 'min:1'],
        ], [
            'nomorMeja.required'   => 'Pilih nomor meja terlebih dahulu (1–10).',
            'nomorMeja.between'    => 'Nomor meja hanya tersedia 1 sampai 10.',
            'metodeBayar.required' => 'Pilih metode pembayaran (Tunai atau QRIS).',
            'items.required'       => 'Keranjang pesanan masih kosong.',
            'items.min'            => 'Minimal pilih 1 menu untuk membuat pesanan.',
        ]);

        // Jalankan seluruh pengecekan & penyimpanan dalam satu transaksi database
        $hasil = DB::transaction(function () use ($validated) {
            $menuIds = collect($validated['items'])->pluck('id_menu')->unique()->all();
            $menus   = Menu::with(['resep.bahan'])
                ->whereIn('id_menu', $menuIds)
                ->get()
                ->keyBy('id_menu');

            // Akumulasi total kebutuhan setiap bahan baku dari seluruh item di keranjang
            $kebutuhanBahan = []; // [id_bahan => total_takaran_dibutuhkan]
            $subtotal       = 0;

            foreach ($validated['items'] as $item) {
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

            // Kunci baris bahan baku di database dan periksa apakah stok mencukupi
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
                        'selisih'    => $tersedia - $dibutuhkan, // bernilai negatif sesuai UI
                        'satuan'     => $bahan->satuanDasar ?? '',
                    ];
                }
            }

            // Jika ada minimal 1 bahan yang kurang, batalkan pesanan dan kembalikan daftar kekurangannya
            if (!empty($bahanKurang)) {
                return [
                    'sukses' => false,
                    'pesan'  => 'Stok bahan baku tidak mencukupi untuk pesanan ini.',
                    'kurang' => $bahanKurang,
                ];
            }

            // Hitung Service Charge (5%), Pajak Restoran PB1 (10% dari Subtotal + Service), & Total Akhir
            $serviceCharge = round($subtotal * 0.05, 2);
            $pajak         = round(($subtotal + $serviceCharge) * 0.10, 2);
            $total         = $subtotal + $serviceCharge + $pajak;

            // Simpan header pesanan
            $pesanan = Pesanan::create([
                'id_user'       => Auth::id(),
                'nomorMeja'     => $validated['nomorMeja'],
                'metodeBayar'   => $validated['metodeBayar'],
                'status'        => 'Baru',
                'subtotal'      => $subtotal,
                'serviceCharge' => $serviceCharge,
                'pajak'         => $pajak,
                'total'         => $total,
                'dibuatPada'    => now(),
            ]);

            // Simpan rincian item pesanan
            foreach ($validated['items'] as $item) {
                $menu = $menus->get($item['id_menu']);

                ItemPesanan::create([
                    'id_pesanan'         => $pesanan->id_pesanan,
                    'id_menu'            => $menu->id_menu,
                    'jumlahPorsi'        => $item['qty'],
                    'hargaJualSaatPesan' => $menu->hargaJual,
                ]);
            }

            // Potong stok fisik pada tabel bahan & catat log ke tabel pesanan_bahan
            foreach ($kebutuhanBahan as $idBahan => $jumlahTerpotong) {
                $bahan = $stokBahanDb->get($idBahan);
                $bahan->decrement('stok', $jumlahTerpotong);

                PesananBahan::create([
                    'id_pesanan'      => $pesanan->id_pesanan,
                    'id_bahan'        => $idBahan,
                    'jumlah' => $jumlahTerpotong,
                ]);
            }

            return [
                'sukses'     => true,
                'id_pesanan' => $pesanan->id_pesanan,
            ];
        });

        // Jika stok kurang: kembalikan ke halaman POS dengan keranjang tetap terjaga + tabel bahan kurang
        if (!$hasil['sukses']) {
            return back()
                ->withInput()
                ->with('stok_kurang', $hasil['kurang'])
                ->with('error_stok', $hasil['pesan']);
        }

        // Jika berhasil: langsung buka halaman struk pesanan
        return redirect()->route('kasir.pesanan.struk', $hasil['id_pesanan']);
    }
}
