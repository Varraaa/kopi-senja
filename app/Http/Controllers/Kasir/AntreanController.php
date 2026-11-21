<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;

class AntreanController extends Controller
{
    
    // Otomatis menyuntikkan PesananService agar siap dipakai di semua fungsi controller ini
    public function __construct(protected PesananService $pesananService)
    {
    }

    // Menampilkan halaman daftar antrean pesanan, kartu statistik KPI, filter, dan panel detail
    public function index(Request $request)
    {
        $statusFilter  = $request->input('status', 'semua');
        $pembuatFilter = $request->input('pembuat', 'semua');
        $cari          = trim((string) $request->input('q', ''));

        // Hitung data statistik untuk 4 kartu KPI & badge tab filter
        $totalAntreanAktif = Pesanan::whereIn('status', ['Baru', 'Diproses'])->count();
        $jumlahBaru        = Pesanan::where('status', 'Baru')->count();
        $jumlahDiproses    = Pesanan::where('status', 'Diproses')->count();
        $selesaiHariIni    = Pesanan::where('status', 'Selesai')->whereDate('dibuatPada', today())->count();
        $countSemua        = Pesanan::count();
        $countSelesai      = Pesanan::where('status', 'Selesai')->count();

        // Bangun query daftar pesanan beserta relasi yang dibutuhkan
        $query = Pesanan::with(['items.menu', 'user', 'bahanTerpotong.bahan'])
            ->orderByDesc('dibuatPada');

        // Filter berdasarkan tab status (Baru, Diproses, Selesai)
        if ($statusFilter !== 'semua') {
            $query->where('status', ucfirst($statusFilter));
        }

        // Filter berdasarkan peran pembuat pesanan (Kasir atau Pelanggan)
        if ($pembuatFilter !== 'semua') {
            $query->whereHas('user', fn ($q) => $q->where('role', ucfirst($pembuatFilter)));
        }

        // Filter pencarian berdasarkan nomor meja atau ID pesanan (#ORD-...)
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

        // Ambil pesanan yang diklik kasir untuk ditampilkan di panel detail sebelah kanan
        $selectedId      = $request->input('selected');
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

    // Memperbarui status pesanan (Baru -> Diproses -> Selesai) melalui PesananService
    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Diproses,Selesai'],
        ]);

        // Validasi & eksekusi perubahan status di dalam PesananService
        if (!$this->pesananService->ubahStatus($pesanan, $validated['status'])) {
            return back()->with('error', 'Perubahan status pesanan tidak valid.');
        }

        $kode = '#ORD-' . $pesanan->dibuatPada->format('Ymd') . '-' . str_pad($pesanan->id_pesanan, 3, '0', STR_PAD_LEFT);

        return back()->with('success', "Status pesanan {$kode} diperbarui menjadi {$validated['status']}.");
    }

    
    // Membatalkan pesanan berstatus 'Baru' dan mengembalikan stok bahan baku via PesananService
    public function batalkan(Pesanan $pesanan)
    {
        // Jalankan pembatalan & rollback stok bahan di dalam PesananService
        if (!$this->pesananService->batalkanPesanan($pesanan)) {
            return back()->with('error', 'Pesanan yang sudah diproses atau selesai tidak dapat dibatalkan.');
        }

        $kode = '#ORD-' . $pesanan->dibuatPada->format('Ymd') . '-' . str_pad($pesanan->id_pesanan, 3, '0', STR_PAD_LEFT);


        return back()->with('success', "Pesanan {$kode} dibatalkan. Stok bahan baku telah dikembalikan otomatis ke gudang.");
    }
}