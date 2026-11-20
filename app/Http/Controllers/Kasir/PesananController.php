<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Services\PesananService;
use App\Support\HappyHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    
    // Otomatis menyuntikkan PesananService agar siap dipakai di semua fungsi controller ini
    public function __construct(protected PesananService $pesananService)
    {
    }

    // Menampilkan halaman POS (Buat Pesanan) beserta katalog menu dan status ketersediaannya
    public function create()
    {
        // Ambil semua menu beserta relasi resep & bahannya, lalu tentukan status ketersediaannya
        $menus = Menu::with(['resep.bahan'])
            ->orderByDesc('aktif')
            ->orderBy('nama')
            ->get()
            ->map(function ($menu) {
                $punyaResep = $menu->resep->isNotEmpty();
                $stokCukup  = $punyaResep && $menu->resep->every(
                    fn ($r) => $r->bahan && $r->bahan->stok >= $r->takaran
                );

                // Tandai menu bisa dipesan hanya jika menu aktif dan seluruh bahan resep mencukupi
                $menu->bisa_dipesan = $menu->aktif && $stokCukup;
                $menu->status_label = !$menu->aktif ? 'Nonaktif' : (!$stokCukup ? 'Habis' : 'Tersedia');

                return $menu;
            });

        // Generate format nomor antrean pesanan berikutnya hari ini (#ORD-YYYYMMDD-XXX)
        $jumlahHariIni   = Pesanan::whereDate('dibuatPada', today())->count() + 1;
        $nomorBerikutnya = '#ORD-' . now()->format('Ymd') . '-' . str_pad($jumlahHariIni, 3, '0', STR_PAD_LEFT);
        $nomorSingkat    = '#ORD-' . str_pad($jumlahHariIni, 3, '0', STR_PAD_LEFT);

        // O2: tampilkan penanda dan hitung diskon di pratinjau bila sedang happy hour
        $happyHour = HappyHour::aktif();

        // Untuk JavaScript halaman POS hanya data yang boleh dilihat Kasir. Resep, harga bahan,
        // HPP, dan margin tidak boleh ikut terkirim (terlihat lewat "view source").
        $menuJs = $menus->mapWithKeys(fn ($m) => [$m->id_menu => [
            'id_menu'   => $m->id_menu,
            'nama'      => $m->nama,
            'hargaJual' => $m->hargaJual,
            'kategori'  => $m->kategori,
        ]]);

        return view('kasir.pesanan.create', compact('menus', 'menuJs', 'nomorBerikutnya', 'nomorSingkat', 'happyHour'));
    }

    // Memvalidasi input dari form POS dan menyerahkan proses transaksi ke PesananService
    public function store(Request $request)
    {
        // Validasi struktur request form pesanan
        $validated = $request->validate([
            'nomorMeja'       => ['required', 'integer', 'between:1,10'],
            'metodeBayar'     => ['required', 'in:Tunai,QRIS'],
            'items'           => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'integer', 'exists:menu,id_menu'],
            'items.*.qty'     => ['required', 'integer', 'min:1'],
        ]);

        // Jalankan pembuatan pesanan & pemotongan stok melalui PesananService
        $hasil = $this->pesananService->buatPesanan(
            Auth::id(),
            (int) $validated['nomorMeja'],
            $validated['metodeBayar'],
            $validated['items']
        );

        // Jika stok bahan baku kurang, kembalikan ke halaman POS beserta rincian bahan yang kurang
        if (!$hasil['sukses']) {
            return back()
                ->withInput()
                ->with('stok_kurang', $hasil['kurang'])
                ->with('error_stok', $hasil['pesan']);
        }

        // Jika transaksi berhasil, arahkan langsung ke halaman tampilan struk pesanan
        return redirect()->route('kasir.pesanan.struk', $hasil['pesanan']->id_pesanan);
    }

    // Menampilkan halaman khusus struk transaksi pesanan
    public function struk(Pesanan $pesanan)
    {
        // Muat relasi item menu dan data kasir pembuat pesanan
        $pesanan->load(['items.menu', 'user']);

        return view('kasir.pesanan.struk', compact('pesanan'));
    }
}