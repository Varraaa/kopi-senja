@extends('layouts.sidebar')

@section('title', 'Antrean & Pengelolaan Pesanan')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- Header Halaman -->
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Antrean &amp; Pengelolaan Pesanan</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pantau antrean meja aktif, proses penyajian, dan kelola pembatalan
                pesanan.</p>
        </div>

        <!-- 4 Kartu Ringkasan Antrean -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs">
                <p class="text-[11px] font-semibold tracking-wider text-gray-400 uppercase">Total Antrean Aktif</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalAntreanAktif }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs">
                <p class="text-[11px] font-semibold tracking-wider text-blue-600 uppercase">Baru</p>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="text-3xl font-bold text-gray-900">{{ $jumlahBaru }}</span>
                    <span class="text-xs text-gray-500">Pesanan</span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs">
                <p class="text-[11px] font-semibold tracking-wider text-amber-600 uppercase">Diproses</p>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="text-3xl font-bold text-gray-900">{{ $jumlahDiproses }}</span>
                    <span class="text-xs text-gray-500">Pesanan</span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs">
                <p class="text-[11px] font-semibold tracking-wider text-emerald-600 uppercase">Selesai Hari Ini</p>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="text-3xl font-bold text-gray-900">{{ $selesaiHariIni }}</span>
                    <span class="text-xs text-gray-500">Pesanan</span>
                </div>
            </div>
        </div>

        <!-- Filter Status, Pencarian & Pembuat -->
        <div
            class="bg-white p-3.5 rounded-2xl border border-gray-200/90 shadow-2xs flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <!-- Tab Filter Status -->
            <div class="flex flex-wrap items-center gap-1.5 text-xs font-semibold">
                @php
                    $tabs = [
                        'semua' => "Semua ({$countSemua})",
                        'baru' => "Baru ({$jumlahBaru})",
                        'diproses' => "Diproses ({$jumlahDiproses})",
                        'selesai' => "Selesai ({$countSelesai})",
                    ];
                @endphp
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('kasir.antrean.index', array_merge(request()->except('page', 'selected'), ['status' => $key])) }}"
                        class="px-3.5 py-2 rounded-xl transition {{ $statusFilter === $key ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200/70' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <!-- Form Pencarian & Filter Pembuat -->
            <form action="{{ route('kasir.antrean.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <div class="relative flex-1 sm:w-60">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input type="search" name="q" value="{{ $cari }}"
                        placeholder="Cari No. Pesanan atau Meja..."
                        class="w-full pl-9 pr-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl text-gray-900 focus:ring-gray-800 focus:border-gray-800">
                </div>

                <select name="pembuat" onchange="this.form.submit()"
                    class="py-2 pl-3 pr-8 text-xs font-medium bg-gray-50 border border-gray-200 rounded-xl text-gray-700 focus:ring-gray-800 focus:border-gray-800">
                    <option value="semua" @selected($pembuatFilter === 'semua')>Semua Pembuat</option>
                    <option value="kasir" @selected($pembuatFilter === 'kasir')>Kasir</option>
                    <option value="pelanggan" @selected($pembuatFilter === 'pelanggan')>Pelanggan</option>
                </select>
            </form>
        </div>

        <!-- Daftar Antrean & Panel Detail Pesanan -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Daftar Antrean Meja -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-200/90 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                        </svg>
                        <h2 class="text-sm font-bold text-gray-900">Daftar Antrean Meja</h2>
                    </div>
                    <span class="text-[11px] text-gray-400">Klik baris untuk detail &amp; aksi</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left text-gray-700">
                        <thead class="bg-gray-50 text-[11px] font-semibold text-gray-500 border-b border-gray-200/80">
                            <tr>
                                <th class="px-4 py-3">No. Pesanan</th>
                                <th class="px-3 py-3">Waktu</th>
                                <th class="px-3 py-3">Meja</th>
                                <th class="px-3 py-3">Pembuat</th>
                                <th class="px-3 py-3">Metode</th>
                                <th class="px-3 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($pesanans as $p)
                                @php
                                    $kodeOrd =
                                        '#ORD-' .
                                        $p->dibuatPada->format('Ymd') .
                                        '-' .
                                        str_pad($p->id_pesanan, 3, '0', STR_PAD_LEFT);
                                    $isSelected = $pesananTerpilih && $pesananTerpilih->id_pesanan === $p->id_pesanan;
                                    $isKasir = $p->user && strtolower($p->user->role) === 'kasir';
                                    $badgeClass = match ($p->status) {
                                        'Baru' => 'bg-blue-50 text-blue-600',
                                        'Diproses' => 'bg-amber-50 text-amber-600',
                                        'Selesai' => 'bg-emerald-50 text-emerald-600',
                                        'Dibatalkan' => 'bg-gray-100 text-gray-500',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp
                                <tr onclick="window.location='{{ route('kasir.antrean.index', array_merge(request()->query(), ['selected' => $p->id_pesanan])) }}'"
                                    class="cursor-pointer transition {{ $isSelected ? 'bg-gray-100/90 border-l-4 border-l-gray-900' : 'bg-white hover:bg-gray-50' }}">
                                    <td class="px-4 py-3.5 font-bold text-gray-900 leading-snug">{{ $kodeOrd }}</td>
                                    <td class="px-3 py-3.5 text-gray-500 whitespace-nowrap">
                                        {{ $p->dibuatPada->format('H:i') }} WIB</td>
                                    <td class="px-3 py-3.5 font-bold text-gray-900 whitespace-nowrap">Meja
                                        {{ $p->nomorMeja }}</td>
                                    <td class="px-3 py-3.5">
                                        <span
                                            class="px-2 py-0.5 rounded-md text-[11px] font-medium {{ $isKasir ? 'bg-gray-100 text-gray-700' : 'bg-blue-50/70 text-blue-700' }}">
                                            {{ $isKasir ? 'Kasir (' . ucfirst($p->user->username) . ')' : 'Pelanggan' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3.5 text-gray-600">{{ $p->metodeBayar }}</td>
                                    <td class="px-3 py-3.5 text-right font-bold text-gray-900 whitespace-nowrap">
                                        Rp{{ number_format($p->total, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span
                                            class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold {{ $badgeClass }}">
                                            {{ $p->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-10 text-center text-xs text-gray-400">
                                        Tidak ada data pesanan yang sesuai dengan filter saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer Tabel & Pagination -->
                <div
                    class="px-5 py-3.5 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-gray-500">
                    <span>Menampilkan {{ $pesanans->count() }} dari {{ $pesanans->total() }} pesanan terdaftar</span>
                    <div>{{ $pesanans->links() }}</div>
                </div>
            </div>

            <!-- Panel Detail & Aksi Pesanan Terpilih -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-gray-200/90 shadow-2xs">
                @if ($pesananTerpilih)
                    @php
                        $kodeDetail =
                            '#ORD-' .
                            $pesananTerpilih->dibuatPada->format('Ymd') .
                            '-' .
                            str_pad($pesananTerpilih->id_pesanan, 3, '0', STR_PAD_LEFT);
                        $isKasirDetail = $pesananTerpilih->user && strtolower($pesananTerpilih->user->role) === 'kasir';
                        $badgeDetail = match ($pesananTerpilih->status) {
                            'Baru' => 'bg-blue-50 text-blue-600',
                            'Diproses' => 'bg-amber-50 text-amber-600',
                            'Selesai' => 'bg-emerald-50 text-emerald-600',
                            'Dibatalkan' => 'bg-gray-100 text-gray-500',
                            default => 'bg-gray-100 text-gray-600',
                        };
                    @endphp

                    <div class="space-y-5">
                        <!-- Header Detail -->
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <h2 class="text-base font-bold text-gray-900">{{ $kodeDetail }}</h2>
                                    <span
                                        class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-0.5 rounded-lg">Meja
                                        {{ $pesananTerpilih->nomorMeja }}</span>
                                </div>
                                <span
                                    class="text-xs font-semibold px-2.5 py-0.5 rounded-md {{ $badgeDetail }}">{{ $pesananTerpilih->status }}</span>
                            </div>
                            <div class="flex justify-between text-[11px] text-gray-500 mt-2">
                                <span>{{ $pesananTerpilih->dibuatPada->format('d M Y, H:i') }} WIB</span>
                                <span>Pembuat:
                                    {{ $isKasirDetail ? 'Kasir (' . ucfirst($pesananTerpilih->user->username) . ')' : 'Pelanggan (' . ($pesananTerpilih->user->username ?? '-') . ')' }}</span>
                            </div>
                        </div>

                        <!-- Rincian Item Pesanan -->
                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-[11px] font-semibold tracking-wider text-gray-400 uppercase mb-3">Rincian Item
                                Pesanan</p>
                            <div class="space-y-2.5">
                                @foreach ($pesananTerpilih->items as $it)
                                    <div
                                        class="flex items-center justify-between text-xs pb-2 border-b border-gray-100 last:border-0 last:pb-0">
                                        <div>
                                            <p class="font-bold text-gray-900">{{ $it->menu->nama ?? 'Menu' }}@if ($it->ukuran === 'Large') (Large)@endif</p>
                                            <p class="text-[11px] text-gray-400">{{ $it->jumlahPorsi }}x @
                                                Rp{{ number_format($it->hargaJualSaatPesan, 0, ',', '.') }}</p>
                                        </div>
                                        <span
                                            class="font-bold text-gray-900">Rp{{ number_format($it->hitungSubtotalItem(), 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Ringkasan Tagihan -->
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200/80 space-y-2 text-xs">
                            <div class="flex justify-between text-gray-600"><span>Subtotal</span><span
                                    class="font-semibold text-gray-900">Rp{{ number_format($pesananTerpilih->subtotal, 0, ',', '.') }}</span>
                            </div>
                            @if ($pesananTerpilih->diskon > 0)
                                <div class="flex justify-between text-emerald-700"><span>Diskon Happy Hour (Minuman
                                        20%)</span><span
                                        class="font-semibold">-Rp{{ number_format($pesananTerpilih->diskon, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-gray-600"><span>Service (5%)</span><span
                                    class="font-semibold text-gray-900">Rp{{ number_format($pesananTerpilih->serviceCharge, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600 pb-2 border-b border-gray-200/80"><span>Pajak
                                    Restoran (10%)</span><span
                                    class="font-semibold text-gray-900">Rp{{ number_format($pesananTerpilih->pajak, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center pt-0.5">
                                <span class="text-sm font-bold text-gray-900">Total Pembayaran</span>
                                <span
                                    class="text-lg font-bold text-gray-900">Rp{{ number_format($pesananTerpilih->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center pt-1 text-[11px] text-gray-500">
                                <span>Metode Pembayaran:</span>
                                <span
                                    class="bg-white border border-gray-200 px-2 py-0.5 rounded-md font-semibold text-gray-700">{{ $pesananTerpilih->metodeBayar }}
                                    (Tercatat)</span>
                            </div>
                        </div>

                        <!-- Tombol Aksi Berdasarkan Siklus Pesanan -->
                        @if ($pesananTerpilih->status === 'Baru')
                            <div class="grid grid-cols-2 gap-3 pt-1">
                                <form action="{{ route('kasir.antrean.status', $pesananTerpilih->id_pesanan) }}"
                                    method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Diproses">
                                    <button type="submit"
                                        class="w-full py-2.5 px-4 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-xl transition cursor-pointer">
                                        Proses Pesanan &rarr;
                                    </button>
                                </form>

                                <button type="button" onclick="bukaModalBatal()"
                                    class="w-full py-2.5 px-4 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-xl transition cursor-pointer">
                                    &otimes; Batalkan Pesanan
                                </button>
                            </div>
                        @elseif($pesananTerpilih->status === 'Diproses')
                            <div class="space-y-2 pt-1">
                                <form action="{{ route('kasir.antrean.status', $pesananTerpilih->id_pesanan) }}"
                                    method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Selesai">
                                    <button type="submit"
                                        class="w-full py-2.5 px-4 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-xl transition cursor-pointer">
                                        &#10003; Selesaikan Pesanan
                                    </button>
                                </form>
                                <button type="button" disabled
                                    class="w-full py-2 px-4 bg-gray-100 text-gray-400 text-xs font-semibold rounded-xl cursor-not-allowed">
                                    Batalkan Pesanan (Terkunci)
                                </button>
                                <p class="text-[11px] text-center text-gray-400 italic">"Pesanan yang sudah diproses tidak
                                    dapat dibatalkan."</p>
                            </div>
                        @elseif($pesananTerpilih->status === 'Dibatalkan')
                            <div
                                class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 text-xs text-gray-600 space-y-1">
                                <p class="font-bold text-gray-800">Log Pembatalan Otomatis:</p>
                                <p class="text-[11px]">Dibatalkan pada
                                    {{ $pesananTerpilih->dibatalkanPada?->format('d M Y, H:i') }} WIB &bull; Stok bahan
                                    telah dikembalikan otomatis ke gudang.</p>
                            </div>
                        @endif

                        <!-- Footer Link Struk -->
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                            <span class="text-gray-400">Struk POS
                                #{{ str_pad($pesananTerpilih->id_pesanan, 3, '0', STR_PAD_LEFT) }} tersimpan</span>
                            <a href="{{ route('kasir.pesanan.struk', $pesananTerpilih->id_pesanan) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-lg transition">
                                Lihat Struk
                            </a>
                        </div>
                    </div>
                @else
                    <div class="py-16 text-center text-xs text-gray-400">
                        Pilih salah satu pesanan pada tabel di samping untuk melihat rincian dan memproses antrean.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Pembatalan -->
    @if ($pesananTerpilih && $pesananTerpilih->status === 'Baru')
        @php
            $kodeModal =
                '#ORD-' .
                $pesananTerpilih->dibuatPada->format('Ymd') .
                '-' .
                str_pad($pesananTerpilih->id_pesanan, 3, '0', STR_PAD_LEFT);
        @endphp
        <div id="modalBatalPesanan" tabindex="-1" aria-hidden="true"
            onclick="if(event.target === this) tutupModalBatal()"
            class="hidden fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-[1px] p-4">
            <div class="relative w-full max-w-md bg-white rounded-2xl border border-gray-200 p-6 shadow-xl">
                <div class="flex items-start gap-3.5">
                    <div
                        class="flex-shrink-0 w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Batalkan Pesanan?</h3>
                        <p class="text-sm text-gray-500 mt-1 leading-relaxed">
                            Pesanan <span class="font-semibold text-gray-800">{{ $kodeModal }}</span> akan
                            dibatalkan dan stok bahan baku otomatis dikembalikan.
                        </p>
                    </div>
                </div>

                <form action="{{ route('kasir.antrean.batalkan', $pesananTerpilih->id_pesanan) }}" method="POST"
                    class="mt-6 flex items-center justify-end gap-2.5">
                    @csrf
                    @method('PATCH')
                    <button type="button" onclick="tutupModalBatal()"
                        class="px-4 py-2 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer">
                        Kembali
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition cursor-pointer">
                        Ya, Batalkan
                    </button>
                </form>
            </div>
        </div>

        <script>
            function bukaModalBatal() {
                document.getElementById('modalBatalPesanan').classList.remove('hidden');
            }

            function tutupModalBatal() {
                document.getElementById('modalBatalPesanan').classList.add('hidden');
            }
        </script>
    @endif
@endsection
