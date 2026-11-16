@extends('layouts.sidebar')

@section('title', 'Catat Stok Masuk')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Breadcrumb, Judul & 2 Kartu Status Atas -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <nav class="text-[11px] font-semibold tracking-wider text-gray-400 uppercase mb-1">
                INVENTARIS &gt; <span class="text-gray-800">STOK MASUK</span>
            </nav>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Pencatatan Stok Masuk</h1>
            <p class="text-sm text-gray-500 mt-1">Catat penerimaan dan pembelian bahan baku dari supplier untuk memperbarui stok operasional secara akurat.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="bg-white px-4 py-2.5 rounded-xl border border-gray-200 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-700">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" /></svg>
                </div>
                <div>
                    <p class="text-[10px] font-medium text-gray-400">Total Masuk Hari Ini</p>
                    <p class="text-xs font-bold text-gray-900">{{ $masukHariIni ?? 4 }} Penerimaan</p>
                </div>
            </div>

            <div class="bg-white px-4 py-2.5 rounded-xl border border-gray-200 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-700">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" /></svg>
                </div>
                <div>
                    <p class="text-[10px] font-medium text-gray-400">Role Otorisasi</p>
                    <p class="text-xs font-bold text-gray-900">Manajer Outlet</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Sukses Dismissible Flowbite -->
    @if (session('stok_sukses'))
        <div id="alert-stok" class="flex items-start p-4 text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200" role="alert">
            <svg class="shrink-0 w-4 h-4 mt-0.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <div class="ms-3 text-xs leading-relaxed">
                <p class="font-bold text-emerald-900">Stok Berhasil Ditambahkan</p>
                <p class="mt-0.5">{!! session('stok_sukses') !!}</p>
            </div>
            <button type="button" data-dismiss-target="#alert-stok" aria-label="Close" class="ms-auto -mx-1.5 -my-1.5 text-emerald-600 rounded-lg p-1.5 hover:bg-emerald-100 inline-flex items-center justify-center h-7 w-7 cursor-pointer">
                ✕
            </button>
        </div>
    @endif

    <!-- Grid 2 Kolom: Form Pembelian Bahan & Proyeksi Inventaris -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Kiri (7 Kolom): Catat Pembelian Bahan -->
        <div class="lg:col-span-7 bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs">
            <div class="flex items-start justify-between gap-2 mb-5">
                <div>
                    <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <span class="w-5 h-5 rounded border border-gray-300 flex items-center justify-center text-xs">+</span>
                        <span>Catat Pembelian Bahan</span>
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Tambahkan kuantitas bahan yang baru diterima ke inventaris aktif.</p>
                </div>
                <span class="bg-gray-100 text-gray-600 text-[11px] font-semibold px-2.5 py-1 rounded-md">Mode Input Cepat</span>
            </div>

            <form action="{{ Route::has('manajer.stok-masuk.store') ? route('manajer.stok-masuk.store') : '#' }}" method="POST" id="form-stok-masuk" class="space-y-4">
                @csrf

                <!-- Tanggal Pembelian -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-bold text-gray-800">Tanggal Pembelian &amp; Penerimaan</label>
                        <span class="text-[11px] text-gray-400">Wajib diisi</span>
                    </div>
                    <input type="datetime-local" name="tanggal" value="{{ now()->format('Y-m-d\TH:i') }}" required
                           class="bg-gray-100 border-0 text-gray-900 text-xs font-semibold rounded-lg focus:ring-2 focus:ring-gray-800 block w-full px-3.5 py-2.5">
                </div>

                <!-- Pilih Bahan Baku -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="select-bahan" class="text-xs font-bold text-gray-800">Pilih Bahan Baku (Master Materials)</label>
                        <span class="text-[11px] text-gray-400">Tersedia {{ isset($bahans) ? $bahans->count() : 7 }} bahan aktif</span>
                    </div>
                    <select id="select-bahan" name="id_bahan" onchange="updateProyeksi()" required
                            class="bg-white border border-gray-300 text-gray-900 text-xs font-semibold rounded-lg focus:ring-gray-800 focus:border-gray-800 block w-full px-3.5 py-2.5">
                        @forelse($bahans ?? [] as $b)
                            <option value="{{ $b->id_bahan }}"
                                    data-nama="{{ $b->nama }}"
                                    data-sku="RAW-{{ str_pad($b->id_bahan, 2, '0', STR_PAD_LEFT) }}"
                                    data-stok="{{ $b->stok }}"
                                    data-satuan="{{ $b->satuanDasar }}">
                                {{ $b->nama }} (RAW-{{ str_pad($b->id_bahan, 2, '0', STR_PAD_LEFT) }})
                            </option>
                        @empty
                            <option value="1" data-nama="Biji Kopi Arabika" data-sku="RAW-BKA-01" data-stok="450" data-satuan="g">Biji Kopi Arabika (RAW-BKA-01)</option>
                            <option value="2" data-nama="Susu Segar UHT" data-sku="RAW-SHT-02" data-stok="1200" data-satuan="ml">Susu Segar UHT (RAW-SHT-02)</option>
                        @endforelse
                    </select>
                </div>

                <!-- Jumlah Masuk -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="input-jumlah" class="text-xs font-bold text-gray-800">Jumlah Masuk</label>
                        <span class="text-[11px] text-gray-400">Aturan: Angka kuantitas harus &gt; 0</span>
                    </div>
                    <div class="relative">
                        <input type="number" id="input-jumlah" name="jumlah" value="2000" min="0.01" step="0.01" oninput="updateProyeksi()" required
                               class="bg-white border border-gray-300 text-gray-900 text-sm font-bold rounded-lg focus:ring-gray-800 focus:border-gray-800 block w-full pl-3.5 pr-12 py-2.5">
                        <span id="badge-satuan-input" class="absolute inset-y-0 right-2 my-auto h-6 px-2 bg-gray-100 text-gray-600 text-xs font-bold rounded flex items-center">
                            g
                        </span>
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1.5">
                        Satuan dasar: <strong id="info-satuan">g</strong> &bull; Stok saat ini: <strong id="info-stok-sekarang">450 g</strong>
                    </p>
                </div>

                <!-- Tombol Reset & Simpan -->
                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="reset" onclick="setTimeout(updateProyeksi, 10)" class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition cursor-pointer">
                        <span>&#8634; Reset</span>
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 text-xs font-semibold text-white bg-gray-800 hover:bg-gray-900 rounded-lg transition cursor-pointer">
                        <span>&#8853; Simpan Stok Masuk</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Kanan (5 Kolom): Proyeksi Inventaris (Live Calculation) -->
        <div class="lg:col-span-5 bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" /></svg>
                    <span>Proyeksi Inventaris</span>
                </h2>
                <span class="text-[11px] text-gray-400">Kalkulasi Otomatis</span>
            </div>

            <!-- Box Bahan Terpilih -->
            <div class="p-3.5 rounded-xl bg-gray-100/80 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-white border border-gray-200 flex items-center justify-center text-gray-700 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                </div>
                <div>
                    <p id="proyeksi-nama" class="text-xs font-bold text-gray-900">Biji Kopi Arabika</p>
                    <p id="proyeksi-sku" class="text-[11px] text-gray-500 mt-0.5">SKU: RAW-BKA-01</p>
                </div>
            </div>

            <!-- Rincian Perhitungan -->
            <div class="space-y-3 text-xs border-b border-gray-100 pb-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Stok Fisik Saat Ini</span>
                    <span id="proyeksi-stok-lama" class="font-bold text-gray-900">450 g</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-emerald-600 font-medium">+ Kuantitas Diterima</span>
                    <span id="proyeksi-tambah" class="font-bold text-emerald-600">+2.000 g</span>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-gray-900">Estimasi Total Stok Baru</span>
                <span id="proyeksi-total" class="text-base font-extrabold text-gray-900">2.450 g</span>
            </div>

            <!-- Catatan Otorisasi -->
            <div class="p-3.5 rounded-lg bg-gray-100/80 flex items-start gap-2.5 text-[11px] text-gray-500 leading-relaxed">
                <svg class="w-4 h-4 text-gray-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                <span>Setiap entri penerimaan diverifikasi otomatis oleh otorisasi Manajer dan langsung memperbarui ketersediaan resep minuman pada sistem kasir.</span>
            </div>
        </div>
    </div>

    <!-- Riwayat Stok Masuk -->
    <div class="bg-white rounded-xl border border-gray-200/90 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-base font-bold text-gray-900">Riwayat Stok Masuk</h2>
                    <span class="bg-gray-100 text-gray-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                        {{ isset($riwayatStok) ? $riwayatStok->count() : 8 }} transaksi penerimaan
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Daftar seluruh riwayat log bahan baku yang masuk ke gudang operasional.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <input type="text" id="search-riwayat" onkeyup="cariRiwayat()" placeholder="Cari nama bahan / SKU..."
                           class="bg-gray-100 border-0 text-gray-900 text-xs rounded-lg focus:ring-2 focus:ring-gray-800 pl-3.5 pr-8 py-2">
                </div>
            </div>
        </div>

        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="text-xs font-semibold text-gray-500 bg-gray-50/70 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3">Tanggal Penerimaan</th>
                        <th class="px-4 py-3">Nama Bahan (SKU)</th>
                        <th class="px-4 py-3 text-right">Jumlah Masuk</th>
                        <th class="px-4 py-3 text-center">Satuan Dasar</th>
                        <th class="px-4 py-3">Dicatat Oleh</th>
                        <th class="px-5 py-3 text-right">Status Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($riwayatStok ?? [] as $log)
                        <tr class="bg-white hover:bg-gray-50 baris-riwayat">
                            <td class="px-5 py-3.5 text-xs font-medium text-gray-800">
                                {{ \Carbon\Carbon::parse($log->tanggal)->format('d M Y, H:i') }} WIB
                            </td>
                            <td class="px-4 py-3.5 nama-riwayat">
                                <p class="font-bold text-gray-900">{{ $log->bahan->nama }}</p>
                                <p class="text-[11px] text-gray-400">RAW-{{ str_pad($log->id_bahan, 2, '0', STR_PAD_LEFT) }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-right font-bold text-emerald-600">
                                +{{ number_format($log->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $log->bahan->satuanDasar }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-gray-700 capitalize">
                                {{ $log->user->username ?? 'Manajer' }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-3 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Selesai / Terverifikasi
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white">
                            <td class="px-5 py-3.5 text-xs font-medium text-gray-800">03 Nov 2026, 08:30 WIB</td>
                            <td class="px-4 py-3.5"><p class="font-bold text-gray-900">Biji Kopi Arabika</p><p class="text-[11px] text-gray-400">RAW-BKA-01</p></td>
                            <td class="px-4 py-3.5 text-right font-bold text-emerald-600">+2.000</td>
                            <td class="px-4 py-3.5 text-center"><span class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-0.5 rounded">g</span></td>
                            <td class="px-4 py-3.5 text-xs text-gray-700">Manajer</td>
                            <td class="px-5 py-3.5 text-right"><span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-3 py-1 rounded-full">&bull; Selesai / Terverifikasi</span></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function formatAngka(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    function updateProyeksi() {
        const select = document.getElementById('select-bahan');
        const option = select.options[select.selectedIndex];
        const nama = option.getAttribute('data-nama');
        const sku = option.getAttribute('data-sku');
        const stokLama = parseFloat(option.getAttribute('data-stok')) || 0;
        const satuan = option.getAttribute('data-satuan') || 'g';
        const jumlahMasuk = parseFloat(document.getElementById('input-jumlah').value) || 0;
        const totalBaru = stokLama + jumlahMasuk;

        document.getElementById('badge-satuan-input').textContent = satuan;
        document.getElementById('info-satuan').textContent = satuan;
        document.getElementById('info-stok-sekarang').textContent = formatAngka(stokLama) + ' ' + satuan;

        document.getElementById('proyeksi-nama').textContent = nama;
        document.getElementById('proyeksi-sku').textContent = 'SKU: ' + sku;
        document.getElementById('proyeksi-stok-lama').textContent = formatAngka(stokLama) + ' ' + satuan;
        document.getElementById('proyeksi-tambah').textContent = '+' + formatAngka(jumlahMasuk) + ' ' + satuan;
        document.getElementById('proyeksi-total').textContent = formatAngka(totalBaru) + ' ' + satuan;
    }

    function cariRiwayat() {
        const keyword = document.getElementById('search-riwayat').value.toLowerCase();
        document.querySelectorAll('.baris-riwayat').forEach(row => {
            const text = row.querySelector('.nama-riwayat').textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', updateProyeksi);
</script>
@endpush
@endsection