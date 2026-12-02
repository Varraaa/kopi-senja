<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\ItemPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    // Menampilkan ringkasan: laporan penjualan per menu, stok kritis, dan analisis HPP & margin
    public function index(Request $request)
    {
        // Rentang tanggal harus valid; bila tidak, kembali ke tampilan bawaan dengan pesan galat
        $cek = Validator::make($request->all(), [
            'tanggal_mulai'   => ['nullable', 'date_format:Y-m-d'],
            'tanggal_selesai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai'],
        ], [
            'tanggal_mulai.date_format'          => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.date_format'        => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal'     => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        if ($cek->fails()) {
            return redirect()->route('manajer.dashboard')->with('error', $cek->errors()->first());
        }

        // Tentukan rentang tanggal filter (default: awal bulan ini s/d hari ini)
        $tanggalMulai   = $request->input('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = $request->input('tanggal_selesai', now()->format('Y-m-d'));

        // Hitung laporan penjualan per menu (kecualikan pesanan yang dibatalkan)
        $laporanPenjualan = ItemPesanan::query()
            ->join('pesanan', 'item_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('menu', 'item_pesanan.id_menu', '=', 'menu.id_menu')
            ->whereBetween(DB::raw('DATE(pesanan.dibuatPada)'), [$tanggalMulai, $tanggalSelesai])
            ->whereNull('pesanan.dibatalkanPada')
            ->select(
                'menu.id_menu',
                'menu.nama',
                DB::raw('SUM(item_pesanan.jumlahPorsi) as total_terjual'),
                DB::raw('SUM(item_pesanan.jumlahPorsi * item_pesanan.hargaJualSaatPesan) as total_pendapatan')
            )
            ->groupBy('menu.id_menu', 'menu.nama')
            ->orderByDesc('total_terjual')
            ->get();

        // Total porsi dan total pendapatan pada periode terpilih
        $totalPorsi      = $laporanPenjualan->sum('total_terjual');
        $totalPendapatan = $laporanPenjualan->sum('total_pendapatan');

        // O4: jumlah pesanan per jam (0-23) pada rentang tanggal yang sama; pesanan dibatalkan tidak dihitung
        $perJam = Pesanan::query()
            ->whereBetween(DB::raw('DATE(dibuatPada)'), [$tanggalMulai, $tanggalSelesai])
            ->whereNull('dibatalkanPada')
            ->selectRaw('HOUR(dibuatPada) as jam, COUNT(*) as jumlah')
            ->groupBy('jam')
            ->pluck('jumlah', 'jam');

        // Lengkapi 24 jam supaya jam tanpa pesanan bernilai 0
        $jamRamai = collect(range(0, 23))->map(fn ($j) => (object) [
            'jam'    => $j,
            'jumlah' => (int) ($perJam[$j] ?? 0),
        ]);
        $puncak = $jamRamai->max('jumlah');   // jumlah pesanan pada jam paling ramai

        // 3. Ambil daftar bahan baku yang stoknya sama atau di bawah batas minimum
        $bahanMenipis = Bahan::whereColumn('stok', '<=', 'batasMinimum')
            ->orderBy('stok')
            ->get();

        $jumlahBahanKritis = $bahanMenipis->count();

        // 4. Hitung HPP dan Margin keuntungan untuk setiap menu yang memiliki resep
        $semuaMenu = Menu::with(['resep.bahan'])
            ->whereHas('resep')
            ->orderBy('nama')
            ->get(); // ambil hasil yang cocok dari database

        $analisisMenu = $semuaMenu->map(function ($menu) {
            // Hitung modal (HPP) dari seluruh takaran resep * harga satuan bahan
            $hpp = $menu->resep->sum(function ($item) {
                return $item->bahan
                    ? ($item->takaran * $item->bahan->hargaPerSatuanDasar)
                    : 0; // data bahan tidak ada dihitung 0
            });

            $margin = $menu->hargaJual - $hpp;
            $persen = $menu->hargaJual > 0 ? ($margin / $menu->hargaJual) * 100 : 0;

            return (object) [
                'nama'         => $menu->nama,
                'hargaJual'    => $menu->hargaJual,
                'hpp'          => $hpp,
                'margin'       => $margin,
                'persenMargin' => $persen,
            ];
        });

        // Hitung rata-rata persentase margin seluruh menu
        $marginRataRata = $analisisMenu->isNotEmpty()
            ? $analisisMenu->avg('persenMargin')
            : 0;

        // Ambil tanggal sinkronisasi harga supplier paling akhir
        $bahanTerbaru = Bahan::whereNotNull('hargaDiperbaruiPada')
            ->latest('hargaDiperbaruiPada')
            ->first();

        $terakhirSinkron = $bahanTerbaru
            ? $bahanTerbaru->hargaDiperbaruiPada->format('d M Y')
            : now()->format('d M Y');

        return view('manajer.dashboard', compact(
            'laporanPenjualan',
            'totalPorsi',
            'totalPendapatan',
            'bahanMenipis',
            'jumlahBahanKritis',
            'analisisMenu',
            'marginRataRata',
            'terakhirSinkron',
            'tanggalMulai',
            'tanggalSelesai',
            'jamRamai',
            'puncak'
        ));
    }
}