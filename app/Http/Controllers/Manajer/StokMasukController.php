<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    // Menampilkan halaman stok masuk
    public function index()
    {
        // Ambil semua master bahan baku, urut abjad untuk dropdown pilihan
        $bahans = Bahan::orderBy('nama')->get();

        // Ambil seluruh riwayat stok masuk dari yang paling baru beserta nama bahannya
        $riwayatStok = StokMasuk::with('bahan')
            ->orderByDesc('tanggal')
            ->get();

        // Hitung jumlah transaksi penerimaan stok khusus hari ini
        $masukHariIni = StokMasuk::whereDate('tanggal', today())->count();

        return view('manajer.stok-masuk.index', compact('bahans', 'riwayatStok', 'masukHariIni'));
    }

    // Menyimpan data penerimaan stok baru dan otomatis menambah stok bahan
    public function store(Request $request)
    {
        // Menyimpan data penerimaan stok baru dan otomatis menambah stok bahan
        $validated = $request->validate([
            'tanggal'  => ['required', 'date'],
            'id_bahan' => ['required', 'exists:bahan,id_bahan'],
            'jumlah'   => ['required', 'numeric', 'gt:0'],
        ], [
            'tanggal.required'  => 'Tanggal pembelian & penerimaan wajib diisi.',
            'id_bahan.required' => 'Pilih bahan baku terlebih dahulu.',
            'id_bahan.exists'   => 'Bahan baku tidak ditemukan.',
            'jumlah.required'   => 'Jumlah masuk wajib diisi.',
            'jumlah.gt'         => 'Jumlah masuk harus lebih besar dari 0.',
        ]);

        // Gunakan transaksi database agar simpan riwayat & tambah stok berjalan bersamaan 
        $pesanSukses = DB::transaction(function () use ($validated) {
            // Kunci baris data bahan sementara agar perhitungan stok tidak bentrok
            $bahan = Bahan::where('id_bahan', $validated['id_bahan'])
                ->lockForUpdate()
                ->firstOrFail();

            // Catat riwayat transaksi stok masuk ke tabel stok_masuk
            StokMasuk::create([
                'id_bahan' => $bahan->id_bahan,
                'jumlah'   => $validated['jumlah'],
                'tanggal'  => $validated['tanggal'],
            ]);

            // Tambahkan jumlah masuk ke stok fisik bahan saat ini (tambah stok bahan)
            $bahan->increment('stok', $validated['jumlah']);
            $bahan->refresh();

            // Format angka untuk pesan notifikasi sukses di halaman
            $jumlahFmt = number_format($validated['jumlah'], 0, ',', '.');
            $stokFmt   = number_format($bahan->stok, 0, ',', '.');

            return "Penerimaan <strong>" . e($bahan->nama) . "</strong> sebanyak <strong>+{$jumlahFmt} {$bahan->satuanDasar}</strong> telah dicatat. Stok baru sekarang: <strong>{$stokFmt} {$bahan->satuanDasar}</strong>.";
        });

        // Kembali ke halaman stok masuk dengan notifikasi berhasil
        return redirect()->route('manajer.stok-masuk.index')
            ->with('stok_sukses', $pesanSukses);
    }
}
