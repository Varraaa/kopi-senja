@extends('layouts.sidebar')

@section('title', 'Catat Stok Masuk')
@php
    $rp = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
    $angka = fn($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
    $angkaInput = fn($n) => rtrim(rtrim(number_format($n, 4, '.', ''), '0'), '.');
    $namaSatuan = ['g' => 'g (gram)', 'ml' => 'ml (mililiter)', 'pcs' => 'pcs'];

    // Galat form "Tambah Menu" tampil di modal; galat lain tampil di bagian atas halaman
    $galatLain = collect($errors->getMessages())
        ->except(['nama_baru', 'harga_jual_baru', 'kategori_baru'])
        ->flatten();
    $bukaModal = $errors->has('nama_baru') || $errors->has('harga_jual_baru') || $errors->has('kategori_baru');

    // Tautan yang mempertahankan pencarian, filter, dan menu terpilih
    $urlMenu = fn($id) => route(
        'manajer.menu.index',
        array_filter([
            'menu' => $id,
            'q' => $kata,
            'filter' => $filter !== 'semua' ? $filter : null,
        ]),
    );
    $urlFilter = fn($f) => route(
        'manajer.menu.index',
        array_filter([
            'menu' => $dipilih?->id_menu,
            'q' => $kata,
            'filter' => $f !== 'semua' ? $f : null,
        ]),
    );

    $kelasInput =
        'block w-full rounded-lg border border-gray-200 bg-gray-50 p-2.5 text-sm text-gray-900 placeholder-gray-400 focus:border-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gray-200';
@endphp

@section('content')
    <div class="p-4 sm:p-6 lg:p-2">

        {{-- Judul + tombol  --}}
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Menu &amp; Resep</h1>
                <p class="mt-1 max-w-xl text-sm text-gray-500">
                    Kelola daftar menu kopi, penetapan harga jual, status ketersediaan, serta formula takaran bahan baku
                    resep.
                </p>
            </div>
            <button type="button" id="btnTambah"
                class="inline-flex items-center gap-2 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-300">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg>
                Tambah Menu
            </button>
        </div>

        {{-- Pesan --}}
        @if (session('berhasil'))
            <div class="mb-4 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800"
                role="alert">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('berhasil') }}
            </div>
        @endif
        @if ($galatLain->isNotEmpty())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($galatLain as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">

            {{-- daftar menu --}}
            <div class="xl:col-span-3">

                {{-- Pencarian + filter --}}
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-wrap items-center gap-3">
                        <form method="GET" action="{{ route('manajer.menu.index') }}"
                            class="relative min-w-[12rem] flex-1">
                            @if ($dipilih)
                                <input type="hidden" name="menu" value="{{ $dipilih->id_menu }}">
                            @endif
                            @if ($filter !== 'semua')
                                <input type="hidden" name="filter" value="{{ $filter }}">
                            @endif
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                            </svg>
                            <input type="search" name="q" value="{{ $kata }}" placeholder="Cari nama menu..."
                                class="{{ $kelasInput }} pl-9">
                        </form>

                        <div class="inline-flex rounded-lg bg-gray-100 p-1 text-sm">
                            @foreach (['semua' => 'Semua', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $f => $label)
                                <a href="{{ $urlFilter($f) }}"
                                    class="rounded-md px-3 py-1.5 font-medium {{ $filter === $f ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Tabel menu --}}
                <div class="mt-4 overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
                    <table class="w-full text-left text-sm text-gray-500">
                        <thead class="bg-gray-50 text-xs text-gray-500">
                            <tr>
                                <th class="px-4 py-3 font-medium">Nama Menu</th>
                                <th class="px-4 py-3 font-medium">Harga Jual</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 font-medium">Status Resep</th>
                                <th class="px-4 py-3 font-medium">Ketersediaan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($daftar as $m)
                                @php $terpilih = $dipilih && $dipilih->id_menu == $m->id_menu; @endphp
                                <tr onclick="window.location='{{ $urlMenu($m->id_menu) }}'"
                                    class="cursor-pointer hover:bg-gray-50 {{ $terpilih ? 'bg-gray-50' : '' }}">
                                    <td
                                        class="relative px-4 py-3 {{ $m->aktif ? 'font-medium text-gray-900' : 'text-gray-400' }}">
                                        @if ($terpilih)
                                            <span class="absolute inset-y-2 left-0 w-1 rounded-r bg-gray-900"></span>
                                        @endif
                                        {{ $m->nama }}
                                    </td>
                                    <td
                                        class="whitespace-nowrap px-4 py-3 {{ $m->aktif ? 'text-gray-900' : 'text-gray-400' }}">
                                        {{ $rp($m->hargaJual) }}</td>
                                    <td class="px-4 py-3">
                                        @if ($m->aktif)
                                            <span
                                                class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                                        @else
                                            <span
                                                class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($m->resep->isNotEmpty())
                                            <span
                                                class="whitespace-nowrap rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">Punya
                                                Resep</span>
                                        @else
                                            <span
                                                class="whitespace-nowrap rounded-full bg-orange-50 px-2.5 py-1 text-xs font-medium text-orange-700">Belum
                                                ada resep</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($m->isHabis())
                                            <span
                                                class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">Habis</span>
                                        @else
                                            <span
                                                class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">Tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-gray-400">
                                        @if ($kata !== '' || $filter !== 'semua')
                                            Tidak ada menu yang cocok dengan pencarian atau filter.
                                        @else
                                            Belum ada menu. Klik "Tambah Menu" untuk membuat yang pertama.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div
                        class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 px-4 py-3 text-xs text-gray-500">
                        <span>Menampilkan {{ $daftar->count() }} menu</span>
                        <span>Pilih baris untuk mengonfigurasi detail &amp; resep</span>
                    </div>
                </div>
            </div>

            {{-- detail + resep --}}
            <div class="space-y-6 xl:col-span-2">
                @if ($dipilih)
                    @php
                        $aktifNilai = old('nama') !== null ? (bool) old('aktif') : (bool) $dipilih->aktif;
                        $hpp = $dipilih->hitungHPP();
                        $margin = $dipilih->hitungMargin();
                        $persen = $dipilih->hargaJual > 0 ? ($margin / $dipilih->hargaJual) * 100 : 0;
                    @endphp

                    {{-- Detail & pengaturan --}}
                    <form method="POST" action="{{ route('manajer.menu.update', $dipilih) }}"
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4 flex items-center justify-between gap-2">
                            <h2 class="flex items-center gap-2 text-base font-semibold text-gray-900">
                                <svg class="h-5 w-5 text-gray-700" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0" />
                                    <circle cx="16" cy="6" r="2" />
                                    <circle cx="10" cy="12" r="2" />
                                    <circle cx="18" cy="18" r="2" />
                                </svg>
                                Detail &amp; Pengaturan Menu
                            </h2>
                            <span class="rounded bg-gray-100 px-2 py-1 text-xs text-gray-500">ID:
                                #{{ $dipilih->id_menu }}</span>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="nama" class="mb-1.5 block text-sm text-gray-600">Nama Menu</label>
                                <input id="nama" type="text" name="nama" required maxlength="100"
                                    value="{{ old('nama', $dipilih->nama) }}" class="{{ $kelasInput }}">
                            </div>

                            <div>
                                <label for="hargaJual" class="mb-1.5 block text-sm text-gray-600">Harga Jual (IDR)</label>
                                <div
                                    class="flex items-center overflow-hidden rounded-lg border border-gray-200 bg-gray-50 focus-within:border-gray-400 focus-within:bg-white focus-within:ring-2 focus-within:ring-gray-200">
                                    <span class="pl-3 pr-2 text-sm text-gray-500">Rp</span>
                                    <input id="hargaJual" type="number" name="hargaJual" required min="0"
                                        step="any" value="{{ old('hargaJual', $angkaInput($dipilih->hargaJual)) }}"
                                        class="w-full border-0 bg-transparent p-2.5 pl-0 text-sm text-gray-900 focus:outline-none focus:ring-0">
                                </div>
                            </div>

                            <div>
                                <label for="kategori" class="mb-1.5 block text-sm text-gray-600">Kategori</label>
                                <select id="kategori" name="kategori" required class="{{ $kelasInput }}">
                                    <option value="">Pilih kategori</option>
                                    @foreach (\App\Models\Menu::KATEGORI as $k)
                                        <option value="{{ $k }}" @selected(old('kategori', $dipilih->kategori) === $k)>
                                            {{ $k }}</option>
                                    @endforeach
                                </select>
                                @error('kategori')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Kategori Minuman mendapat diskon 20% pada happy hour
                                    (14.00 sampai sebelum 16.00).</p>
                            </div>

                            {{-- Switch Menu Aktif --}}
                            <label
                                class="flex cursor-pointer items-center justify-between gap-4 rounded-lg bg-gray-50 p-3">
                                <span>
                                    <span class="block text-sm font-semibold text-gray-900">Menu Aktif</span>
                                    <span class="block text-xs text-gray-500">Bila nonaktif, menu tidak dapat dipesan oleh
                                        Kasir maupun Pelanggan.</span>
                                </span>
                                <span class="relative inline-flex shrink-0 items-center">
                                    <input type="checkbox" name="aktif" value="1" class="peer sr-only"
                                        @checked($aktifNilai)>
                                    <span
                                        class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-gray-900 peer-focus:ring-4 peer-focus:ring-gray-200
                                             after:absolute after:start-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all after:content-['']
                                             peer-checked:after:translate-x-full"></span>
                                </span>
                            </label>
                        </div>

                        <div class="mt-5 flex justify-end">
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-300">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                    {{-- Formula resep --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="mb-4 flex items-start justify-between gap-3">
                            <h2 class="flex items-center gap-2 text-base font-semibold text-gray-900">
                                <svg class="h-5 w-5 shrink-0 text-gray-700" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 3h6M10 3v6l-5 9a2 2 0 001.8 3h10.4a2 2 0 001.8-3l-5-9V3" />
                                </svg>
                                Formula Resep Bahan Baku
                            </h2>
                            <span class="max-w-[7rem] text-right text-xs text-gray-500">Komposisi pengurang stok</span>
                        </div>

                        <div class="overflow-x-auto rounded-lg">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-xs text-gray-500">
                                    <tr>
                                        <th class="px-3 py-2 font-medium">Bahan</th>
                                        <th class="px-3 py-2 font-medium">Takaran</th>
                                        <th class="px-3 py-2 font-medium">Satuan Dasar</th>
                                        <th class="px-3 py-2 text-right font-medium">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($dipilih->resep as $r)
                                        @php $b = $r->bahan; @endphp
                                        @if ($b)
                                            <tr>
                                                <td class="px-3 py-3">
                                                    <div class="font-medium text-gray-900">{{ $b->nama }}</div>
                                                    <div class="text-xs text-gray-400">Stok: {{ $angka($b->stok) }}
                                                        {{ $b->satuanDasar }}</div>
                                                </td>
                                                <td class="px-3 py-3">
                                                    {{-- Ubah takaran: otomatis tersimpan saat nilai diganti --}}
                                                    <form method="POST"
                                                        action="{{ route('manajer.menu.resep.simpan', $dipilih) }}">
                                                        @csrf
                                                        <input type="hidden" name="id_bahan"
                                                            value="{{ $b->id_bahan }}">
                                                        <input type="number" name="takaran" min="0"
                                                            step="any" required
                                                            value="{{ $angkaInput($r->takaran) }}"
                                                            onchange="this.form.requestSubmit()"
                                                            class="w-20 rounded-lg border border-gray-200 bg-gray-50 p-2 text-center text-sm text-gray-900 focus:border-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gray-200">
                                                    </form>
                                                </td>
                                                <td class="px-3 py-3">
                                                    <span
                                                        class="whitespace-nowrap rounded bg-gray-100 px-2 py-1 text-xs text-gray-600">{{ $namaSatuan[$b->satuanDasar] ?? $b->satuanDasar }}</span>
                                                </td>
                                                <td class="px-3 py-3 text-right">
                                                    <form method="POST"
                                                        action="{{ route('manajer.menu.resep.hapus', [$dipilih, $b]) }}"
                                                        onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus ' . $b->nama . ' dari resep?') }})">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" title="Hapus dari resep"
                                                            class="rounded-lg p-2 text-gray-400 hover:bg-red-50 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                                stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endif
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-3 py-6 text-center text-sm text-gray-400">Belum
                                                ada bahan pada resep ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Tambah bahan ke resep --}}
                        <form method="POST" action="{{ route('manajer.menu.resep.simpan', $dipilih) }}"
                            class="mt-4 flex flex-wrap items-center gap-2">
                            @csrf
                            <select name="id_bahan" required @disabled($bahanTersedia->isEmpty())
                                class="min-w-[10rem] flex-1 rounded-lg border border-gray-200 bg-gray-50 p-2.5 text-sm text-gray-700 focus:border-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-200">
                                <option value="">
                                    {{ $bahanTersedia->isEmpty() ? 'Semua bahan sudah ada di resep' : 'Pilih bahan dari daftar inventaris...' }}
                                </option>
                                @foreach ($bahanTersedia as $b)
                                    <option value="{{ $b->id_bahan }}">{{ $b->nama }} ({{ $b->satuanDasar }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" name="takaran" min="0" step="any" required
                                placeholder="Takaran" @disabled($bahanTersedia->isEmpty())
                                class="w-24 rounded-lg border border-gray-200 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-200">
                            <button type="submit" @disabled($bahanTersedia->isEmpty())
                                class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 px-3.5 py-2.5 text-sm font-medium text-gray-800 hover:bg-gray-200 focus:outline-none focus:ring-4 focus:ring-gray-200 disabled:cursor-not-allowed disabled:opacity-50">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                                </svg>
                                Tambah Bahan
                            </button>
                        </form>

                        {{-- HPP dan margin --}}
                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-lg bg-gray-50 p-3">
                                <p class="text-xs text-gray-500">Estimasi HPP Resep</p>
                                <p class="mt-1 text-lg font-bold text-gray-900">{{ $rp($hpp) }}</p>
                                <p class="mt-1 text-xs text-gray-500">Berdasarkan harga bahan terkini</p>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-3">
                                <p class="text-xs text-gray-500">Margin Kotor</p>
                                <p class="mt-1 text-lg font-bold {{ $margin >= 0 ? 'text-green-700' : 'text-red-600' }}">
                                    {{ $rp($margin) }}
                                    <span class="text-xs font-medium">({{ number_format($persen, 1, ',', '.') }}%)</span>
                                </p>
                                <p class="mt-1 text-xs text-gray-500">Harga Jual {{ $rp($dipilih->hargaJual) }}</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div
                        class="rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center text-sm text-gray-400">
                        Belum ada menu yang dipilih.
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{--  MODAL: Tambah Menu --}}
    <div id="modalTambah" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 p-4"
        aria-hidden="true">
        <div class="w-full max-w-md rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">Tambah Menu</h3>
                <button type="button" data-tutup
                    class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-700" aria-label="Tutup">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('manajer.menu.store') }}" class="space-y-4 p-5">
                @csrf
                <div>
                    <label for="nama_baru" class="mb-1.5 block text-sm text-gray-600">Nama Menu</label>
                    <input id="nama_baru" type="text" name="nama_baru" required maxlength="100"
                        value="{{ old('nama_baru') }}" class="{{ $kelasInput }}">
                    @error('nama_baru')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="harga_jual_baru" class="mb-1.5 block text-sm text-gray-600">Harga Jual (IDR)</label>
                    <input id="harga_jual_baru" type="number" name="harga_jual_baru" required min="0"
                        step="any" value="{{ old('harga_jual_baru') }}" class="{{ $kelasInput }}">
                    @error('harga_jual_baru')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="kategori_baru" class="mb-1.5 block text-sm text-gray-600">Kategori</label>
                    <select id="kategori_baru" name="kategori_baru" required class="{{ $kelasInput }}">
                        <option value="">Pilih kategori</option>
                        @foreach (\App\Models\Menu::KATEGORI as $k)
                            <option value="{{ $k }}" @selected(old('kategori_baru') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kategori_baru')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <p class="text-xs text-gray-500">Menu baru langsung aktif. Isi resepnya setelah disimpan, menu tanpa resep
                    belum dapat dipesan.</p>

                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" data-tutup
                        class="rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit"
                        class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-300">Simpan
                        Menu</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            var modal = document.getElementById('modalTambah');

            function buka() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.getElementById('nama_baru').focus();
            }

            function tutup() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.getElementById('btnTambah').addEventListener('click', buka);
            modal.querySelectorAll('[data-tutup]').forEach(function(el) {
                el.addEventListener('click', tutup);
            });
            modal.addEventListener('click', function(e) {
                if (e.target === modal) tutup();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') tutup();
            });

            @if ($bukaModal)
                buka();
            @endif
        })();
    </script>
@endsection
