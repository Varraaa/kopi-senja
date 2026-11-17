<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntreanController extends Controller
{
    // Menampilkan daftar antrean
    public function index(Request $request)
    {
        $statusFilter = $request->input('status', 'semua');
        $pembuatFilter = $request->input('pembuat', 'semua');
        $cari = trim((string) $request->input('q', ''));

        // Hitung ringkasan 4 kartu KPI di bagian atas
        $totalAntreanAktif = Pesanan::whereIn('status', ['Baru', 'Diproses'])->count();
        $jumlahBaru        = Pesanan::where('status', 'Baru')->count();
        $jumlahDiproses    = Pesanan::where('status', 'Diproses')->count();
        $selesaiHariIni    = Pesanan::where('status', 'Selesai')
            ->whereDate('dibuatPada', today())
            ->count();

        // Hitung jumlah per status untuk badge tab filter
        $countSemua = Pesanan::count();
        $countSelesai = Pesanan::where('status', 'Selesai')->count();

        // Query utama daftar pesanan dengan relasi item, menu, user pembuat, & log bahan
        $query = Pesanan::with(['items.menu', 'user', 'bahanTerpotong.bahan'])
            ->orderByDesc('dibuatPada');

        // Filter tab status
        if ($statusFilter !== 'semua') {
            $query->where('status', ucfirst($statusFilter));
        }

        // Filter pembuat pesanan (Kasir vs Pelanggan)
        if($pembuatFilter !== 'semua') {
            $query->whereHas('user', function ($q) use ($pembuatFilter) {
                $q->where('role', ucfirst($pembuatFilter));
            });
        }

        // Pencarian nomor pesanan (#ORD-...) atau nomor meja
        if ($cari !== '') {
            $angkaCari = preg_replace('/[^0-9]/', '', $cari);
            $query->where(function ($q) use ($cari, $angkaCari) {
                $q->where('nomorMeja', 'like', "%{$cari}%");
                if ($angkaCari !== '') {
                    $q->orWhere('id_pesanan', (int) $angkaCari);
                }
            });
        }

        $pesanans = $query->paginate(8)->withQueryString();

        // Tentukan pesanan yang sedang dipilih pada panel detail kanan
        $selectedId = $request->input('selected');
        $pesananTerpilih = $selectedId
            ? Pesanan::with(['items.menu', 'user', 'bahanTerpotong.bahan'])->find($selectedId)
            : $pesanans->first();

        return view('kasir.antrean.index', compact(
            'pesanans',
            'pesananTerpilih',
            'totalAntreanAktif',
            'jumlahBaru',
            'jumlahDiproses',
            'selesaiHariIni',
            'countSemua',
            'countSelesai',
            'statusFilter',
            'pembuatFilter',
            'cari'
        ));
    }

    // Memperbarui status pesanan: Baru -> Diproses -> Selesai
    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Diproses,Selesai'],
        ]);

        // Validasi urutan siklus hidup pesanan
        if ($pesanan->status === 'Baru' && $validated['status'] === 'Diproses') {
            $pesanan->update(['status' => 'Diproses']);
            return back()->with('success', "Pesanan #ORD-{$pesanan->id_pesanan} mulai diproses.");
        }

        if ($pesanan->status === 'Diproses' && $validated['status'] === 'Selesai') {
            $pesanan->update(['status' => 'Selesai']);
            return back()->with('success', "Pesanan #ORD-{$pesanan->id_pesanan} telah selesai disajikan.");
        }

        return back()->with('error', 'Perubahan status pesanan tidak valid.');
    }

    // Membatalkan pesanan (hanya boleh saat status masih 'Baru') & mengembalikan stok bahan otomatis
    public function batalkan(Pesanan $pesanan)
    {
        if ($pesanan->status !== 'Baru') {
            return back()->with('error', 'Pesanan yang sudah diproses atau selesai tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($pesanan) {
            // Kunci baris pesanan agar tidak dibatalkan ganda
            $lockedPesanan = Pesanan::with('bahanTerpotong')
                ->where('id_pesanan', $pesanan->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPesanan->status !== 'Baru') {
                return;
            }

            // Kembalikan stok setiap bahan baku yang sempat terpotong
            foreach ($lockedPesanan->bahanTerpotong as $logBahan) {
                $bahan = Bahan::where('id_bahan', $logBahan->id_bahan)
                    ->lockForUpdate()
                    ->first();

                if ($bahan) {
                    $bahan->increment('stok', $logBahan->jumlah);
                }
            }

            // Ubah status pesanan menjadi Dibatalkan dan catat waktu pembatalan
            $lockedPesanan->update([
                'status'         => 'Dibatalkan',
                'dibatalkanPada' => now(),
            ]);
        });

        return back()->with('success', "Pesanan #ORD-{$pesanan->id_pesanan} dibatalkan. Stok bahan baku telah dikembalikan otomatis ke gudang.");
    }
}
