@extends('layouts.sidebar')

@section('title', 'Bahan Baku')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Kelola Bahan Baku &amp; Batas Minimum</h1>
                <p class="text-sm text-gray-500 mt-1">Konfigurasi master bahan baku operasional bar dan ambang peringatan
                    restok otomatis.</p>
            </div>
            <button type="button" onclick="bukaModalTambahBahan()"
                class="inline-flex items-center gap-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition cursor-pointer self-start sm:self-auto">
                <span>+ Tambah Bahan</span>
            </button>
        </div>

        <!-- Alert Sukses / Error -->
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs space-y-1">
                <p class="font-bold">Gagal menyimpan data:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white p-5 rounded-xl border border-gray-200/90 shadow-2xs flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold tracking-wider text-gray-400 uppercase">TOTAL MASTER BAHAN</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1.5">{{ $totalBahan ?? 7 }} <span
                            class="text-xs font-medium text-gray-500">Bahan Terdaftar</span></p>
                    <p class="text-[11px] text-gray-400 mt-1">Katalog Satuan: g, ml, pcs</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200/90 shadow-2xs flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold tracking-wider text-gray-400 uppercase">PERLU RESTOK SEGERA</p>
                    <p class="text-2xl font-bold text-red-600 mt-1.5">{{ $totalMenipis ?? 3 }} <span
                            class="text-xs font-semibold text-red-500">Bahan Menipis</span></p>
                    <p class="text-[11px] text-red-500 mt-1 flex items-center gap-1">&#9888; Di bawah batas minimum</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center text-red-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200/90 shadow-2xs flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold tracking-wider text-gray-400 uppercase">VALUASI STOK AKTIF</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1.5">
                        Rp{{ number_format($valuasiStok ?? 4850000, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-gray-400 mt-1">Berdasarkan unit cost supplier</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Bahan Baku -->
        <div class="bg-white rounded-xl border border-gray-200/90 shadow-2xs overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-sm font-bold text-gray-900">Daftar Bahan Baku</span>
                </div>
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <input type="text" id="filter-bahan" onkeyup="cariBahan()" placeholder="Cari nama bahan baku..."
                        class="bg-white border border-gray-200 text-gray-900 text-xs rounded-lg focus:ring-gray-800 focus:border-gray-800 block w-full pl-9 py-2">
                </div>
            </div>

            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-700" id="tabel-bahan">
                    <thead class="text-xs font-semibold text-gray-500 bg-gray-50/70 border-b border-gray-200">
                        <tr>
                            <th class="px-5 py-3">Nama Bahan</th>
                            <th class="px-4 py-3 text-center">Satuan Dasar</th>
                            <th class="px-4 py-3 text-right">Stok Saat Ini</th>
                            <th class="px-4 py-3 text-right">Batas Minimum</th>
                            <th class="px-4 py-3 text-right">Harga per Satuan</th>
                            <th class="px-4 py-3 text-center">Harga Diperbarui</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-5 py-3 text-right">Atur Batas Minimum</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($bahans ?? [] as $b)
                            @php $menipis = $b->stok <= $b->batasMinimum; @endphp
                            <tr class="bg-white hover:bg-gray-50 baris-bahan">
                                <td class="px-5 py-3.5">
                                    <p class="font-bold text-gray-900 nama-bahan">{{ $b->nama }}</p>
                                    <p class="text-[11px] text-gray-400">
                                        BHN-{{ str_pad($b->id_bahan, 2, '0', STR_PAD_LEFT) }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span
                                        class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-1 rounded-md">{{ $b->satuanDasar }}</span>
                                </td>
                                <td
                                    class="px-4 py-3.5 text-right font-bold {{ $menipis ? 'text-red-600' : 'text-gray-900' }}">
                                    {{ number_format($b->stok, 0, ',', '.') }} {{ $b->satuanDasar }}
                                </td>
                                <td class="px-4 py-3.5 text-right text-gray-600">
                                    {{ number_format($b->batasMinimum, 0, ',', '.') }} {{ $b->satuanDasar }}
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <span
                                        class="font-bold text-gray-900">
                                        Rp{{ rtrim(rtrim(number_format($b->hargaPerSatuanDasar, 4, ',', '.'), '0'), ',') }}
                                    </span>
                                    <span class="text-xs text-gray-400">/ {{ $b->satuanDasar }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-center text-xs text-gray-500">
                                    {{ $b->hargaDiperbaruiPada ? $b->hargaDiperbaruiPada->format('d M Y, H:i') . ' WIB' : '-' }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if ($menipis)
                                        <span
                                            class="inline-flex items-center gap-1 bg-red-50 text-red-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                                            <span>Menipis</span>
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                                            <span>Normal</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form
                                        action="{{ Route::has('manajer.bahan.batas-minimum') ? route('manajer.bahan.batas-minimum', $b->id_bahan) : '#' }}"
                                        method="POST" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <div class="relative w-24">
                                            <input type="number" name="batasMinimum" value="{{ $b->batasMinimum }}"
                                                min="0" step="1" required
                                                class="bg-white border border-gray-300 text-gray-900 text-xs font-bold rounded-lg focus:ring-gray-800 focus:border-gray-800 block w-full pr-8 pl-2.5 py-1.5 text-right">
                                            <span
                                                class="absolute inset-y-0 right-0 flex items-center pr-2 text-[10px] text-gray-400">{{ $b->satuanDasar }}</span>
                                        </div>
                                        <button type="submit"
                                            class="bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition cursor-pointer">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-xs text-gray-400">
                                    Belum ada data bahan baku terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 bg-gray-50/70 border-t border-gray-100 text-xs text-gray-500">
                Menampilkan {{ isset($bahans) ? $bahans->count() : 0 }} dari {{ isset($bahans) ? $bahans->count() : 0 }}
                bahan baku
            </div>
        </div>
    </div>

    <!-- Modal Tambah Bahan Baru -->
    <div id="modal-tambah-bahan" tabindex="-1" aria-hidden="true"
        onclick="if(event.target === this) tutupModalTambahBahan()"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-[1px] p-4">
        <div class="relative w-full max-w-md bg-white rounded-xl shadow-xl border border-gray-200">
            <div class="flex items-center justify-between p-4 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-900">Tambah Bahan Baku Baru</h3>
                <button type="button" onclick="tutupModalTambahBahan()"
                    class="text-gray-400 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center cursor-pointer">✕</button>
            </div>
            <form action="{{ Route::has('manajer.bahan.store') ? route('manajer.bahan.store') : '#' }}" method="POST"
                class="p-5 space-y-4">
                @csrf
                <div>
                    <label for="inputNamaBahan" class="block text-xs font-semibold text-gray-700 mb-1">Nama Bahan</label>
                    <input type="text" id="inputNamaBahan" name="nama" placeholder="Contoh: Bubuk Cokelat Premium"
                        required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Satuan Dasar</label>
                        <select name="satuanDasar" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                            <option value="g">Gram (g)</option>
                            <option value="ml">Mililiter (ml)</option>
                            <option value="pcs">Pcs (pcs)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Batas Minimum</label>
                        <input type="number" name="batasMinimum" min="0" value="500" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Harga per Satuan Dasar (Rp)</label>
                    <input type="number" name="hargaPerSatuanDasar" min="0" placeholder="250" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="tutupModalTambahBahan()"
                        class="px-4 py-2 text-xs font-semibold text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-gray-800 rounded-lg hover:bg-gray-900 cursor-pointer">Simpan
                        Bahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModalTambahBahan() {
            const modal = document.getElementById('modal-tambah-bahan');
            modal.classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('inputNamaBahan')?.focus();
            }, 50);
        }

        function tutupModalTambahBahan() {
            document.getElementById('modal-tambah-bahan').classList.add('hidden');
        }

        function cariBahan() {
            const keyword = document.getElementById('filter-bahan').value.toLowerCase();
            document.querySelectorAll('.baris-bahan').forEach(row => {
                const nama = row.querySelector('.nama-bahan').textContent.toLowerCase();
                row.style.display = nama.includes(keyword) ? '' : 'none';
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                tutupModalTambahBahan();
            }
        });
    </script>
@endsection
