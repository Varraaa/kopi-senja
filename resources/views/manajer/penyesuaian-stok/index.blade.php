@extends('layouts.sidebar')

@section('title', 'Penyesuaian Stok')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Penyesuaian Stok</h1>
            <p class="text-sm text-gray-500 mt-0.5">Catat bahan rusak atau hasil stok opname. Alasan wajib diisi.</p>
        </div>

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form penyesuaian -->
        <form action="{{ route('manajer.penyesuaian-stok.store') }}" method="POST"
            class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-800 mb-1.5">Bahan baku</label>
                <select name="id_bahan" required
                    class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl">
                    <option value="">-- Pilih bahan --</option>
                    @foreach ($bahans as $b)
                        <option value="{{ $b->id_bahan }}" @selected(old('id_bahan') == $b->id_bahan)>
                            {{ $b->nama }} (stok {{ number_format($b->stok, 2, ',', '.') }} {{ $b->satuanDasar }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-800 mb-1.5">Jenis penyesuaian</label>
                <select name="jenis" id="jenis" required
                    class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl">
                    <option value="Rusak" @selected(old('jenis') === 'Rusak')>Bahan rusak (stok dikurangi)</option>
                    <option value="Opname" @selected(old('jenis') === 'Opname')>Stok opname (stok diganti hasil hitung)</option>
                </select>
            </div>

            <div>
                <label id="labelJumlah" class="block text-xs font-semibold text-gray-800 mb-1.5">Jumlah rusak</label>
                <input type="number" name="jumlah" step="0.01" min="0" value="{{ old('jumlah') }}" required
                    class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-800 mb-1.5">Alasan (wajib)</label>
                <input type="text" name="alasan" maxlength="255" value="{{ old('alasan') }}" required
                    placeholder="Contoh: susu basi, tumpah, hasil hitung fisik"
                    class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl">
            </div>

            <div class="md:col-span-2">
                <button type="submit"
                    class="px-5 py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-xl cursor-pointer">
                    Simpan Penyesuaian
                </button>
            </div>
        </form>

        <!-- Riwayat -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs">
            <h2 class="text-base font-bold text-gray-900 mb-3">Riwayat Penyesuaian</h2>
            <div class="overflow-x-auto rounded-xl border border-gray-200">
                <table class="w-full text-xs text-left">
                    <thead class="bg-gray-100 text-[11px] font-semibold text-gray-600 uppercase">
                        <tr>
                            <th class="px-3 py-2">Waktu</th>
                            <th class="px-3 py-2">Bahan</th>
                            <th class="px-3 py-2">Jenis</th>
                            <th class="px-3 py-2 text-right">Sebelum</th>
                            <th class="px-3 py-2 text-right">Sesudah</th>
                            <th class="px-3 py-2 text-right">Selisih</th>
                            <th class="px-3 py-2">Alasan</th>
                            <th class="px-3 py-2">Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($riwayat as $r)
                            <tr>
                                <td class="px-3 py-2">{{ $r->dibuatPada->format('d M Y H:i') }}</td>
                                <td class="px-3 py-2 font-semibold text-gray-900">{{ $r->bahan->nama ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $r->jenis }}</td>
                                <td class="px-3 py-2 text-right">{{ number_format($r->stokSebelum, 2, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right">{{ number_format($r->stokSesudah, 2, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right font-bold {{ $r->selisih < 0 ? 'text-red-600' : 'text-emerald-600' }}">
                                    {{ $r->selisih > 0 ? '+' : '' }}{{ number_format($r->selisih, 2, ',', '.') }}
                                </td>
                                <td class="px-3 py-2">{{ $r->alasan }}</td>
                                <td class="px-3 py-2">{{ $r->user->username ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-3 py-6 text-center text-gray-400">Belum ada penyesuaian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Label kolom jumlah mengikuti jenis penyesuaian
        const jenis = document.getElementById('jenis');
        const ubahLabel = () => document.getElementById('labelJumlah').textContent =
            jenis.value === 'Rusak' ? 'Jumlah rusak' : 'Stok hasil hitung fisik';
        jenis.addEventListener('change', ubahLabel);
        ubahLabel();
    </script>
@endsection
