@extends('layouts.sidebar')

@section('title', 'Dashboard & Laporan')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Header Halaman -->
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Dashboard &amp; Laporan</h1>
            <p class="text-sm text-gray-500 mt-1">Ringkasan performa penjualan, ketersediaan stok kritis, serta analisis HPP
                dan margin menu.</p>
        </div>

        <!-- 3 Card Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Card 1: Total Pendapatan -->
            <div class="bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-medium text-gray-500">Total Pendapatan Periode</span>
                    <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">
                    Rp{{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
                </div>
                <p class="text-xs text-gray-500 mt-2">Dari {{ number_format($totalPorsi ?? 0, 0, ',', '.') }} porsi terjual
                </p>
            </div>

            <!-- Card 2: Bahan Menipis -->
            <div class="bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-medium text-gray-500">Bahan Menipis</span>
                    @if (($jumlahBahanKritis ?? 0) > 0)
                        <span class="bg-red-100 text-red-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                            Perlu Pembelian
                        </span>
                    @else
                        <span class="bg-emerald-100 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                            Aman
                        </span>
                    @endif
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">
                    {{ $jumlahBahanKritis ?? 0 }} Bahan Kritis
                </div>
                <p class="text-xs text-gray-500 mt-2">Stok &le; batas minimum operasional</p>
            </div>

            <!-- Card 3: Margin Rata-rata -->
            <div class="bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-medium text-gray-500">Margin Rata-rata</span>
                    @if (($marginRataRata ?? 0) >= 50)
                        <span class="bg-emerald-100 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                            Sehat
                        </span>
                    @elseif(($marginRataRata ?? 0) > 0)
                        <span class="bg-amber-100 text-amber-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                            Cukup
                        </span>
                    @else
                        <span class="bg-red-100 text-red-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                            Rugi / Minus
                        </span>
                    @endif
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($marginRataRata ?? 0, 1) }}%
                </div>
                <p class="text-xs text-gray-500 mt-2">Rata-rata margin menu</p>
            </div>
        </div>

        <!-- Section 1: Laporan Penjualan per Menu -->
        <div class="bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Laporan Penjualan per Menu</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Data akumulasi kuantitas dan nilai transaksi per menu.</p>
                </div>

                <!-- Filter Tanggal  -->
                <form action="{{ route('manajer.dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center bg-gray-100 rounded-lg px-3 py-1.5 border border-gray-200">
                        <span class="text-xs text-gray-500 mr-2">Mulai:</span>
                        <input type="date" name="tanggal_mulai"
                            value="{{ $tanggalMulai ?? now()->startOfMonth()->format('Y-m-d') }}"
                            class="bg-transparent border-0 p-0 text-xs font-semibold text-gray-800 focus:ring-0">
                    </div>
                    <div class="flex items-center bg-gray-100 rounded-lg px-3 py-1.5 border border-gray-200">
                        <span class="text-xs text-gray-500 mr-2">Selesai:</span>
                        <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai ?? now()->format('Y-m-d') }}"
                            class="bg-transparent border-0 p-0 text-xs font-semibold text-gray-800 focus:ring-0">
                    </div>
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold px-4 py-2 rounded-lg transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 4.5h14.25M3 9h9.75M3 13.5h5.25m5.25-.75L17.25 9m0 0L21 12.75M17.25 9v12" />
                        </svg>
                        <span>Tampilkan</span>
                    </button>
                </form>
            </div>

            <div class="relative overflow-x-auto rounded-lg border border-gray-200/80">
                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="text-xs font-semibold text-gray-600 bg-gray-100/90 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-4 py-3">Nama Menu</th>
                            <th scope="col" class="px-4 py-3 text-right">Jumlah Terjual</th>
                            <th scope="col" class="px-4 py-3 text-right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($laporanPenjualan ?? [] as $item)
                            <tr class="bg-white hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $item->nama }}</td>
                                <td class="px-4 py-3 text-right text-gray-700">
                                    {{ number_format($item->total_terjual, 0, ',', '.') }} porsi</td>
                                <td class="px-4 py-3 text-right font-medium text-gray-900">
                                    Rp{{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-xs text-gray-400">
                                    Belum ada transaksi penjualan pada periode
                                    {{ \Carbon\Carbon::parse($tanggalMulai ?? now()->startOfMonth())->format('d M Y') }}
                                    &ndash; {{ \Carbon\Carbon::parse($tanggalSelesai ?? now())->format('d M Y') }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-100/90 font-bold text-gray-900 border-t border-gray-200">
                        <tr>
                            <td class="px-4 py-3">Total</td>
                            <td class="px-4 py-3 text-right">{{ number_format($totalPorsi ?? 0, 0, ',', '.') }} porsi</td>
                            <td class="px-4 py-3 text-right">Rp{{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <p class="mt-3 text-xs text-gray-500 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                </svg>
                <span>Pendapatan memakai harga saat transaksi terjadi.</span>
            </p>
        </div>

        <!-- Laporan Jam Ramai (O4) -->
        <div class="bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs">
            <h2 class="text-base font-bold text-gray-900">Laporan Jam Ramai</h2>
            <p class="text-xs text-gray-500 mt-0.5">Jumlah pesanan per jam pada rentang tanggal di atas (pesanan dibatalkan tidak dihitung).</p>

            <div class="mt-4 space-y-2">
                @forelse ($jamRamai->where('jumlah', '>', 0) as $j)
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-28 font-semibold text-gray-700">{{ sprintf('%02d.00 - %02d.59', $j->jam, $j->jam) }}</span>
                        <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                            <div class="h-2.5 rounded-full {{ $j->jumlah === $puncak ? 'bg-gray-900' : 'bg-gray-400' }}"
                                style="width: {{ $puncak > 0 ? round($j->jumlah / $puncak * 100) : 0 }}%"></div>
                        </div>
                        <span class="w-24 text-right font-semibold text-gray-900">{{ $j->jumlah }} pesanan</span>
                        @if ($j->jumlah === $puncak)
                            <span class="bg-amber-100 text-amber-700 text-[11px] font-semibold px-2 py-0.5 rounded-full">Paling ramai</span>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-gray-400">Belum ada pesanan pada rentang tanggal ini.</p>
                @endforelse
            </div>
        </div>

        <!-- Section 2: Bahan Menipis -->
        <div class="bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Bahan Menipis</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Daftar inventaris bahan baku dengan level stok sama atau di
                        bawah batas minimum.</p>
                </div>
                @if (($jumlahBahanKritis ?? 0) > 0)
                    <span
                        class="bg-red-100 text-red-600 text-xs font-semibold px-3 py-1 rounded-full self-start sm:self-auto">
                        {{ $jumlahBahanKritis }} Bahan Membutuhkan Stok Masuk
                    </span>
                @else
                    <span
                        class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-full self-start sm:self-auto">
                        Semua Stok Bahan Aman
                    </span>
                @endif
            </div>

            <div class="relative overflow-x-auto rounded-lg border border-gray-200/80">
                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="text-xs font-semibold text-gray-600 bg-gray-100/90 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-4 py-3">Nama Bahan</th>
                            <th scope="col" class="px-4 py-3 text-right">Stok Sekarang</th>
                            <th scope="col" class="px-4 py-3 text-right">Batas Minimum</th>
                            <th scope="col" class="px-4 py-3 text-center">Satuan</th>
                            <th scope="col" class="px-4 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($bahanMenipis ?? [] as $bahan)
                            <tr class="bg-white hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $bahan->nama }}</td>
                                <td class="px-4 py-3 text-right font-bold text-red-600">
                                    {{ number_format($bahan->stok, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-gray-600">
                                    {{ number_format($bahan->batasMinimum, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center text-gray-500 text-xs">{{ $bahan->satuanDasar }}</td>
                                <td class="px-4 py-3 text-right">
                                    <span
                                        class="bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-0.5 rounded-md">Menipis</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-xs text-gray-400">
                                    Tidak ada bahan baku yang berada di bawah batas minimum saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: HPP & Margin per Menu -->
        <div class="bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900">HPP &amp; Margin per Menu</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Analisis rasio biaya modal dan margin keuntungan kotor per
                        satuan menu.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <form action="{{ route('manajer.supplier.sinkron') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-800 border border-gray-200 text-xs font-semibold px-3.5 py-2 rounded-lg transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-gray-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                            <span>Sinkronkan Harga Supplier</span>
                        </button>
                    </form>
                    <span
                        class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold px-3 py-1.5 rounded-full">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Harga dari Supplier</span>
                    </span>
                </div>
            </div>

            <!-- Banner Kondisi Sinkronisasi Cadangan -->
            @if (session('supplier_offline', false))
                <div
                    class="p-3.5 mb-5 rounded-lg bg-amber-50/80 border border-amber-200 flex items-start gap-2.5 text-xs text-amber-800">
                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                    <div>
                        <p class="font-bold">Kondisi Sinkronisasi Cadangan</p>
                        <p class="text-amber-700 mt-0.5">Layanan Supplier tidak dapat dihubungi. Memakai harga terakhir
                            (diperbarui {{ $terakhirSinkron ?? now()->format('d M Y') }}).</p>
                    </div>
                </div>
            @endif

            <div class="relative overflow-x-auto rounded-lg border border-gray-200/80">
                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="text-xs font-semibold text-gray-600 bg-gray-100/90 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-4 py-3">Nama Menu</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Jual</th>
                            <th scope="col" class="px-4 py-3 text-right">HPP</th>
                            <th scope="col" class="px-4 py-3 text-right">Margin (Harga Jual &ndash; HPP)</th>
                            <th scope="col" class="px-4 py-3 text-right">Persentase Margin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($analisisMenu ?? [] as $m)
                            <tr class="bg-white hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $m->nama }}</td>
                                <td class="px-4 py-3 text-right text-gray-800">
                                    Rp{{ number_format($m->hargaJual, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-gray-600">Rp{{ number_format($m->hpp, 0, ',', '.') }}
                                </td>
                                <td
                                    class="px-4 py-3 text-right font-semibold {{ $m->margin >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $m->margin >= 0 ? 'Rp' . number_format($m->margin, 0, ',', '.') : '-Rp' . number_format(abs($m->margin), 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($m->persenMargin >= 0)
                                        <span
                                            class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ number_format($m->persenMargin, 1) }}%</span>
                                    @else
                                        <span
                                            class="bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ number_format($m->persenMargin, 1) }}%
                                            (Negatif)</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-xs text-gray-400">
                                    Belum ada menu yang memiliki formula resep untuk dihitung HPP &amp; marginnya.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
