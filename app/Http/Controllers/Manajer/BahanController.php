<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use Illuminate\Http\Request;

class BahanController extends Controller
{
    // Menampilkan daftar bahan baku, 3 card, dan form batas minimum
    public function index()
    {
        $bahans = Bahan::orderBy('nama')->get();

        $totalBahan = $bahans->count();
        $totalMenipis = $bahans->filter(fn ($b) => $b->stok <= $b->batasMinimum)->count();
        $valuasiStok = $bahans->sum(fn ($b) => $b->stok * $b->hargaPerSatuanDasar);

        $bahanTerbaru = Bahan::whereNotNull('hargaDiperbaruiPada')
            ->latest('hargaDiperbaruiPada')
            ->first();

        $tanggalHarga = $bahanTerbaru
            ? $bahanTerbaru->hargaDiperbaruiPada->format('d M Y')
            : now()->format('d M Y');

        return view('manajer.bahan.index', compact('bahans', 'totalBahan', 'totalMenipis', 'valuasiStok', 'tanggalHarga'));   
    }

    // Menyimpan bahan baku baru dari modal + Tambah Bahan (kelola bahan baku)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'                => ['required', 'string', 'max:100', 'unique:bahan,nama'],
            'satuanDasar'         => ['required', 'in:g,ml,pcs'],
            'batasMinimum'        => ['required', 'numeric', 'min:0'],
            'hargaPerSatuanDasar' => ['required', 'numeric', 'min:0'],
        ], [
            'nama.required'                => 'Nama bahan wajib diisi.',
            'nama.unique'                  => 'Nama bahan tersebut sudah terdaftar.',
            'satuanDasar.in'               => 'Satuan dasar harus g, ml, atau pcs.',
            'batasMinimum.min'             => 'Batas minimum tidak boleh negatif.',
            'hargaPerSatuanDasar.required' => 'Harga per satuan dasar wajib diisi.',
        ]);

        Bahan::create([
            'nama'                => $validated['nama'],
            'satuanDasar'         => $validated['satuanDasar'],
            'stok'                => 0, // Stok awal 0, diisi melalui modul Stok Masuk
            'batasMinimum'        => $validated['batasMinimum'],
            'hargaPerSatuanDasar' => $validated['hargaPerSatuanDasar'],
            'hargaDiperbaruiPada' => now(),
        ]);

        return back()->with('success', "Bahan baku \"{$validated['nama']}\" berhasil ditambahkan.");
    }

    // Memperbarui batas minimum stok bahan secara inline
    public function updateBatasMinimum(Request $request, int $id)
    {
        $validated = $request->validate([
            'batasMinimum' => ['required', 'numeric', 'min:0'],
        ], [
            'batasMinimum.required' => 'Batas minimum wajib diisi.',
            'batasMinimum.min'      => 'Batas minimum tidak boleh kurang dari 0.',
        ]);

        $bahan = Bahan::findOrFail($id); //cari bahan dengan id itu di tabel bahan
        $bahan->update([
            'batasMinimum' => $validated['batasMinimum'],
        ]);

        return back()->with('success', "Batas minimum \"{$bahan->nama}\" diperbarui menjadi {$validated['batasMinimum']} {$bahan->satuanDasar}.");
    }
}
