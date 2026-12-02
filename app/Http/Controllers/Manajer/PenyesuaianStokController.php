<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\PenyesuaianStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenyesuaianStokController extends Controller
{
    // Form penyesuaian + riwayat 50 penyesuaian terakhir
    public function index()
    {
        $bahans  = Bahan::orderBy('nama')->get();
        $riwayat = PenyesuaianStok::with(['bahan', 'user'])
            ->orderByDesc('dibuatPada')
            ->orderByDesc('id_penyesuaian')
            ->limit(50)
            ->get();

        return view('manajer.penyesuaian-stok.index', compact('bahans', 'riwayat'));
    }

    // Rusak: stok dikurangi sebesar jumlah rusak. Opname: stok diganti dengan hasil hitung fisik.
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_bahan' => ['required', 'exists:bahan,id_bahan'],
            'jenis'    => ['required', 'in:Rusak,Opname'],
            'jumlah'   => ['required', 'numeric', 'min:0', 'max:99999999'],
            'alasan'   => ['required', 'string', 'min:5', 'max:255'],   // alasan WAJIB
        ], [
            'id_bahan.required' => 'Pilih bahan baku terlebih dahulu.',
            'jenis.required'    => 'Pilih jenis penyesuaian.',
            'jumlah.required'   => 'Jumlah wajib diisi.',
            'alasan.required'   => 'Alasan penyesuaian wajib diisi.',
            'alasan.min'        => 'Alasan minimal 5 karakter.',
        ]);

        $jumlah = (float) $data['jumlah'];

        if ($data['jenis'] === 'Rusak' && $jumlah <= 0) {
            return back()->withInput()->withErrors(['jumlah' => 'Jumlah bahan rusak harus lebih besar dari 0.']);
        }

        $bahan = DB::transaction(function () use ($data, $jumlah) {
            // Kunci baris bahan agar tidak bentrok dengan pesanan yang sedang memotong stok
            $bahan   = Bahan::where('id_bahan', $data['id_bahan'])->lockForUpdate()->firstOrFail();
            $sebelum = (float) $bahan->stok;
            $sesudah = $data['jenis'] === 'Rusak' ? $sebelum - $jumlah : $jumlah;

            if ($sesudah < 0) {
                return null;   // stok tidak boleh negatif
            }

            $bahan->update(['stok' => $sesudah]);

            // Catat jejak audit: siapa, kapan, berapa, dan kenapa
            PenyesuaianStok::create([
                'id_bahan'    => $bahan->id_bahan,
                'id_user'     => Auth::id(),
                'jenis'       => $data['jenis'],
                'stokSebelum' => $sebelum,
                'stokSesudah' => $sesudah,
                'selisih'     => $sesudah - $sebelum,
                'alasan'      => trim($data['alasan']),
                'dibuatPada'  => now(),
            ]);

            return $bahan;
        });

        if (! $bahan) {
            return back()->withInput()->withErrors(['jumlah' => 'Jumlah rusak melebihi stok yang tersedia.']);
        }

        return redirect()->route('manajer.penyesuaian-stok.index')
            ->with('success', "Stok {$bahan->nama} disesuaikan menjadi " . number_format($bahan->stok, 2, ',', '.') . " {$bahan->satuanDasar}.");
    }
}
