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

    // Menampilkan halaman POS (Buat Pesanan) beserta katalog menu yang aktif & siap dijual
    public function create()
    {
        // Ambil hanya menu yang berstatus aktif dan sudah memiliki resep
        $menus = Menu::with(['resep.bahan'])
            ->where('aktif', true) // hanya menu yang aktif
            ->whereHas('resep') // hanya menu yang punya minimal satu baris resep (punya resep)
            ->orderBy('nama')
            ->get()
            ->map(function ($menu) {
                // Cek apakah semua bahan di resep menu cukup untuk 1 porsi
                $stokCukup = $menu->resep->every(
                    fn ($r) => $r->bahan && $r->bahan->stok >= $r->takaran
                );

                $menu->bisa_dipesan = $stokCukup; // Menu hanya bisa dipesan kalau stoknya cukup
                $menu->status_label = !$stokCukup ? 'Habis' : 'Tersedia'; //label di pesanan

                return $menu;
            });

        // Buat nomor pesanan berikutnya dari ID pesanan terbesar + 1 (format #ORD-tanggal-urutan 3 digit)
        $nomorUrut       = (Pesanan::max('id_pesanan') ?? 0) + 1;
        $nomorBerikutnya = '#ORD-' . now()->format('Ymd') . '-' . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);
        $nomorSingkat    = '#ORD-' . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);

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

    // Memvalidasi input dari form POS dan menyerahkan proses transaksi ke PesananService (butir inti 4)
    public function store(Request $request)
    {
        // Validasi struktur request form pesanan (butir inti 4)
        $validated = $request->validate([
            'nomorMeja'       => ['required', 'integer', 'between:1,10'],
            'metodeBayar'     => ['required', 'in:Tunai,QRIS'],
            'items'           => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'integer', 'exists:menu,id_menu'], //menu harus ada
            'items.*.qty'     => ['required', 'integer', 'min:1'],
            'items.*.ukuran' => ['nullable', 'in:Reguler,Large'],   // ukuran porsi opsional
        ]);

        // Jalankan pembuatan pesanan & pemotongan stok melalui PesananService (butir inti 4)
        $hasil = $this->pesananService->buatPesanan(
            Auth::id(), //ID user yang sedang login (kasir)
            (int) $validated['nomorMeja'],
            $validated['metodeBayar'],
            $validated['items']
        );

        // Jika stok bahan baku kurang, kembalikan ke halaman POS beserta rincian bahan yang kurang (butir inti 4)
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