@extends('layouts.sidebar')

@section('title', 'Catat Stok Masuk')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Pencatatan Stok Masuk</h1>
                <p class="text-sm text-gray-500 mt-1">Catat penerimaan pembelian bahan baku dari supplier untuk menambah
                    saldo inventaris secara otomatis.</p>
            </div>
            <div
                class="inline-flex items-center gap-2.5 bg-white border border-gray-200/90 px-4 py-2.5 rounded-xl shadow-2xs self-start sm:self-auto">
                <span class="text-xs font-medium text-gray-500">Total Masuk Hari Ini:</span>
                <span class="text-sm font-bold text-gray-900">{{ $masukHariIni ?? 0 }} Transaksi</span>
            </div>
        </div>

        <!-- Alert Notifikasi Sukses -->
        @if (session('stok_sukses'))
            <div class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm"
                role="alert">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <div>
                    <p class="font-bold">Stok Berhasil Ditambahkan</p>
                    <p class="text-xs text-emerald-700 mt-0.5">{!! session('stok_sukses') !!}</p>
                </div>
            </div>
        @endif

        <!-- Alert Validasi Error -->
        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm" role="alert">
                <p class="font-bold mb-1">Periksa Kembali Input Anda:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5 text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Input & Proyeksi Inventaris -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kartu Form Pencatatan Stok Masuk -->
            <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs">
                <div class="mb-5">
                    <h2 class="text-base font-bold text-gray-900">Form Penerimaan Bahan Baku</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Satuan takaran terkunci otomatis mengikuti satuan dasar bahan
                        (g, ml, atau pcs).</p>
                </div>

                <form action="{{ route('manajer.stok-masuk.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Tanggal Pembelian & Penerimaan (Format WIB 24 Jam) -->
                        <div>
                            <label for="pickerTanggalWib" class="block mb-1.5 text-xs font-semibold text-gray-700">Tanggal
                                Pembelian &amp; Penerimaan</label>

                            @php
                                $waktuDefault = old('tanggal', now('Asia/Jakarta')->format('Y-m-d\TH:i'));
                                $labelWaktuDefault =
                                    \Carbon\Carbon::parse($waktuDefault, 'Asia/Jakarta')->format('d M Y, H:i') . ' WIB';
                            @endphp

                            <input type="hidden" id="inputTanggalWib" name="tanggal" value="{{ $waktuDefault }}">

                            <div
                                class="relative flex items-center justify-between bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg p-2.5">
                                <span id="labelTanggalWib" class="font-medium text-gray-900">
                                    {{ $labelWaktuDefault }}
                                </span>

                                <button type="button" onclick="document.getElementById('pickerTanggalWib').showPicker()"
                                    title="Pilih Tanggal & Jam WIB"
                                    class="text-gray-500 hover:text-gray-900 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                    </svg>
                                </button>

                                <input type="datetime-local" id="pickerTanggalWib" required value="{{ $waktuDefault }}"
                                    class="sr-only">
                            </div>
                        </div>

                        <!-- Pilih Bahan Baku -->
                        <div>
                            <label for="id_bahan" class="block mb-1.5 text-xs font-semibold text-gray-700">Pilih Bahan
                                Baku</label>
                            <select id="id_bahan" name="id_bahan" required
                                class="bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-gray-800 focus:border-gray-800 block w-full p-2.5">
                                <option value="" data-satuan="-" data-stok="0" data-nama="Belum ada bahan dipilih">--
                                    Pilih Bahan Baku --</option>
                                @foreach ($bahans as $bahan)
                                    <option value="{{ $bahan->id_bahan }}" data-satuan="{{ $bahan->satuanDasar }}"
                                        data-stok="{{ $bahan->stok }}" data-nama="{{ $bahan->nama }}"
                                        @selected(old('id_bahan') == $bahan->id_bahan)>
                                        {{ $bahan->nama }} (Sisa: {{ number_format($bahan->stok, 0, ',', '.') }}
                                        {{ $bahan->satuanDasar }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Jumlah Masuk + Badge Satuan Otomatis (g / ml / pcs) -->
                    <div>
                        <label for="jumlah" class="block mb-1.5 text-xs font-semibold text-gray-700">Jumlah Masuk</label>
                        <div
                            class="flex rounded-lg border border-gray-200 bg-gray-50 overflow-hidden focus-within:border-gray-800 focus-within:ring-1 focus-within:ring-gray-800">
                            <input type="number" id="jumlah" name="jumlah" step="any" min="0.01" required
                                value="{{ old('jumlah') }}" placeholder="Masukkan kuantitas sesuai satuan dasar..."
                                class="w-full border-0 bg-transparent p-2.5 text-sm text-gray-900 focus:ring-0">
                            <span id="labelSatuan"
                                class="inline-flex items-center px-4 bg-gray-100 border-l border-gray-200 text-xs font-bold text-gray-700">
                                -
                            </span>
                        </div>
                        <p class="mt-1.5 text-[11px] text-gray-400">
                            Pastikan angka sudah dikonversi ke satuan terkecil (<span
                                class="font-semibold text-gray-600">g</span> untuk gram, <span
                                class="font-semibold text-gray-600">ml</span> untuk mililiter, atau <span
                                class="font-semibold text-gray-600">pcs</span> untuk satuan).
                        </p>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Simpan Stok Masuk</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Kartu Proyeksi Inventaris -->
            <div class="bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-gray-900">Proyeksi Inventaris</h2>
                        <span
                            class="bg-gray-100 text-gray-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Simulasi</span>
                    </div>

                    <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200/80 mb-4">
                        <p class="text-[11px] text-gray-500">Bahan Dipilih</p>
                        <p id="proyeksiNamaBahan" class="text-sm font-bold text-gray-900 mt-0.5">Belum ada bahan dipilih
                        </p>
                    </div>

                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-xs text-gray-500">Stok Saat Ini</span>
                            <span id="proyeksiStokAwal" class="font-semibold text-gray-800">0 -</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-xs text-gray-500">Penambahan Masuk</span>
                            <span id="proyeksiTambahan" class="font-semibold text-emerald-600">+0 -</span>
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-xs font-bold text-gray-900">Estimasi Total Stok Baru</span>
                            <span id="proyeksiTotalBaru" class="text-base font-bold text-gray-900">0 -</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Stok Masuk -->
        <div class="bg-white p-6 rounded-xl border border-gray-200/90 shadow-2xs">
            <div class="mb-5">
                <h2 class="text-base font-bold text-gray-900">Riwayat Stok Masuk</h2>
                <p class="text-xs text-gray-500 mt-0.5">Catatan kronologis seluruh penerimaan bahan baku yang telah
                    diinput.</p>
            </div>

            <div class="relative overflow-x-auto rounded-lg border border-gray-200/80">
                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="text-xs font-semibold text-gray-600 bg-gray-100/90 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-4 py-3">Waktu Penerimaan</th>
                            <th scope="col" class="px-4 py-3">Nama Bahan</th>
                            <th scope="col" class="px-4 py-3 text-right">Jumlah Masuk</th>
                            <th scope="col" class="px-4 py-3 text-center">Satuan</th>
                            <th scope="col" class="px-4 py-3 text-right">Dicatat Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($riwayatStok ?? [] as $log)
                            <tr class="bg-white hover:bg-gray-50">
                                <td class="px-4 py-3.5 text-xs text-gray-600">
                                    {{ $log->tanggal ? $log->tanggal->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : '-' }}
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-gray-900">
                                    {{ $log->bahan->nama ?? 'Bahan Dihapus' }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-bold text-emerald-600">
                                    +{{ number_format($log->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-0.5 rounded-md">
                                        {{ $log->bahan->satuanDasar ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right text-xs font-medium text-gray-700">
                                    Manajer
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-xs text-gray-400">
                                    Belum ada riwayat pencatatan stok masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectBahan = document.getElementById('id_bahan');
            const inputJumlah = document.getElementById('jumlah');
            const labelSatuan = document.getElementById('labelSatuan');
            const proyeksiNamaBahan = document.getElementById('proyeksiNamaBahan');
            const proyeksiStokAwal = document.getElementById('proyeksiStokAwal');
            const proyeksiTambahan = document.getElementById('proyeksiTambahan');
            const proyeksiTotalBaru = document.getElementById('proyeksiTotalBaru');

            const inputTanggalWib = document.getElementById('inputTanggalWib');
            const pickerTanggalWib = document.getElementById('pickerTanggalWib');
            const labelTanggalWib = document.getElementById('labelTanggalWib');
            let waktuDiubahManual = {{ old('tanggal') ? 'true' : 'false' }};

            function formatLabelWib(nilaiIso) {
                if (!nilaiIso) return;
                const [tglPart, jamPart] = nilaiIso.split('T');
                const [tahun, bulan, hari] = tglPart.split('-');
                const namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                    'Des'
                ];
                labelTanggalWib.textContent =
                    `${hari} ${namaBulan[parseInt(bulan, 10) - 1]} ${tahun}, ${jamPart} WIB`;
            }

            // Sinkronisasi jam real-time WIB setiap detik selama belum diubah manual
            function perbaruiJamRealTimeWib() {
                if (waktuDiubahManual) return;

                const parts = new Intl.DateTimeFormat('en-CA', {
                    timeZone: 'Asia/Jakarta',
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }).formatToParts(new Date());

                const getPart = (type) => parts.find(p => p.type === type)?.value || '';
                const jam = getPart('hour') === '24' ? '00' : getPart('hour');
                const nilaiSekarang =
                    `${getPart('year')}-${getPart('month')}-${getPart('day')}T${jam}:${getPart('minute')}`;

                inputTanggalWib.value = nilaiSekarang;
                pickerTanggalWib.value = nilaiSekarang;
                formatLabelWib(nilaiSekarang);
            }

            pickerTanggalWib.addEventListener('change', function() {
                if (!this.value) return;
                waktuDiubahManual = true;
                inputTanggalWib.value = this.value;
                formatLabelWib(this.value);
            });

            function perbaruiSatuanDanProyeksi() {
                const opsiTerpilih = selectBahan.options[selectBahan.selectedIndex];
                const namaBahan = opsiTerpilih ? (opsiTerpilih.dataset.nama || 'Belum ada bahan dipilih') :
                    'Belum ada bahan dipilih';
                const satuan = opsiTerpilih ? (opsiTerpilih.dataset.satuan || '-') : '-';
                const stokAwal = opsiTerpilih ? (parseFloat(opsiTerpilih.dataset.stok) || 0) : 0;
                const jumlahMasuk = parseFloat(inputJumlah.value) || 0;
                const totalBaru = stokAwal + jumlahMasuk;

                // Update badge satuan (g / ml / pcs) di samping input
                labelSatuan.textContent = satuan;

                // Update kartu simulasi proyeksi inventaris
                proyeksiNamaBahan.textContent = namaBahan;
                proyeksiStokAwal.textContent = stokAwal.toLocaleString('id-ID') + ' ' + satuan;
                proyeksiTambahan.textContent = '+' + jumlahMasuk.toLocaleString('id-ID') + ' ' + satuan;
                proyeksiTotalBaru.textContent = totalBaru.toLocaleString('id-ID') + ' ' + satuan;
            }

            selectBahan.addEventListener('change', perbaruiSatuanDanProyeksi);
            inputJumlah.addEventListener('input', perbaruiSatuanDanProyeksi);

            perbaruiJamRealTimeWib();
            setInterval(perbaruiJamRealTimeWib, 1000);
            perbaruiSatuanDanProyeksi();
        });
    </script>
@endsection
