@extends('layouts.sidebar')

@section('title', 'Reset Password Pelanggan')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">

        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Reset Password Pelanggan</h1>
                <p class="text-sm text-gray-500 mt-0.5">Bantu pelanggan yang lupa password dengan memberikan sandi sementara
                    secara langsung di kasir.</p>
            </div>
            <span
                class="inline-flex items-center gap-1.5 bg-white border border-gray-200 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-700 self-start sm:self-auto">
                <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
                Verifikasi Gerai
            </span>
        </div>

        <!-- Pencarian Nomor HP Pelanggan -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200/90 shadow-2xs space-y-3">
            <div class="flex items-center justify-between">
                <label for="nomor_hp" class="text-xs font-bold text-gray-900">Nomor HP Pelanggan</label>
                <span class="text-[11px] text-gray-400">Format: 08xxxxxxxxxx</span>
            </div>

            <form action="{{ route('kasir.reset-pelanggan.index') }}" method="GET"
                class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                    </svg>
                    <input type="text" id="nomor_hp" name="nomor_hp" value="{{ $nomorHp }}" required
                        placeholder="Masukkan nomor HP pelanggan (contoh: 081298765432)"
                        class="w-full pl-10 pr-4 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl text-gray-900 focus:ring-gray-800 focus:border-gray-800">
                </div>

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-xl transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <span>Cari Akun</span>
                </button>
            </form>

            <p class="text-[11px] text-gray-400">Masukkan nomor handphone aktif yang terdaftar saat pelanggan membuat akun.
            </p>
        </div>

        <!-- Alert Jika Password Berhasil Direset (Menampilkan Password Sementara) -->
        @if (session('reset_berhasil'))
            @php $hasilReset = session('reset_berhasil'); @endphp
            <div class="bg-emerald-50 border border-emerald-200 p-5 rounded-2xl space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-emerald-800">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <h2 class="text-sm font-bold">Password Berhasil Direset</h2>
                    </div>
                    <span class="bg-emerald-100 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-md">Aktif
                        Seketika</span>
                </div>

                <p class="text-xs text-emerald-700">
                    Berikan password sementara berikut kepada pelanggan <strong>{{ $hasilReset['nomor_hp'] }}</strong>.
                    Pelanggan akan diminta mengganti password saat login berikutnya.
                </p>

                <div class="flex items-center justify-between bg-white border border-emerald-200 px-4 py-3 rounded-xl">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">Password Sementara</p>
                        <p id="teksPasswordSementara"
                            class="text-xl font-mono font-bold tracking-widest text-gray-900 mt-0.5">
                            {{ $hasilReset['password'] }}</p>
                    </div>
                    <button type="button" onclick="salinPassword()"
                        class="px-3.5 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                        <span id="labelSalin">Salin Password</span>
                    </button>
                </div>
            </div>
        @endif

        <!-- Alert Jika Nomor HP Tidak Ditemukan -->
        @if ($tidakDitemukan)
            <div class="bg-red-50 border border-red-200 p-5 rounded-2xl flex items-start gap-3">
                <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
                <div>
                    <h3 class="text-sm font-bold text-red-800">Akun Pelanggan Tidak Ditemukan</h3>
                    <p class="text-xs text-red-600 mt-0.5">Nomor HP <strong>{{ $nomorHp }}</strong> belum terdaftar
                        sebagai akun pelanggan di sistem. Pastikan nomor sudah sesuai.</p>
                </div>
            </div>
        @endif

        <!-- Hasil Akun Pelanggan Terverifikasi -->
        @if ($pelanggan)
            <div class="bg-white p-6 rounded-2xl border border-gray-200/90 shadow-2xs space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <h2 class="text-base font-bold text-gray-900">Akun Pelanggan Terverifikasi</h2>
                    </div>
                    <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-lg">Pelanggan
                        Terdaftar</span>
                </div>

                <!-- Box Info Akun -->
                <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-[10px] font-semibold tracking-wider text-gray-400 uppercase">Nomor Handphone</p>
                        <p class="text-base font-bold text-gray-900 mt-1">{{ $pelanggan->username }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold tracking-wider text-gray-400 uppercase">Tanggal Terdaftar</p>
                        <p class="text-sm font-semibold text-gray-800 mt-1">
                            {{ $pelanggan->dibuatPada ? \Carbon\Carbon::parse($pelanggan->dibuatPada)->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold tracking-wider text-gray-400 uppercase">Status Akun</p>
                        <span
                            class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Aktif
                        </span>
                    </div>
                </div>

                <!-- Footer Card & Button Reset -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                    <p class="text-xs text-gray-500">Hanya lakukan reset atas permintaan langsung pelanggan yang
                        bersangkutan di gerai.</p>

                    <button type="button" data-modal-target="modalKonfirmasiReset" data-modal-toggle="modalKonfirmasiReset"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-xl transition shrink-0 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <span>Reset Password</span>
                    </button>
                </div>
            </div>

            <!-- Modal Konfirmasi Reset Password -->
            <div id="modalKonfirmasiReset" tabindex="-1" aria-hidden="true"
                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900/50">
                <div class="relative p-4 w-full max-w-md max-h-full">
                    <div class="relative bg-white rounded-2xl border border-gray-200 shadow-lg p-6 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-gray-800" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-900">Konfirmasi Reset Password</h3>
                                <p class="text-xs text-gray-500">Dialog Verifikasi Kasir</p>
                            </div>
                        </div>

                        <p class="text-xs text-gray-600 leading-relaxed">
                            Reset password pelanggan <strong class="text-gray-900">{{ $pelanggan->username }}</strong>?
                            Password lama tidak akan berlaku lagi dan pelanggan wajib mengganti sandi saat login berikutnya.
                        </p>

                        <div class="grid grid-cols-2 gap-2.5 pt-2">
                            <button type="button" data-modal-hide="modalKonfirmasiReset"
                                class="py-2.5 px-4 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 text-xs font-semibold rounded-xl transition cursor-pointer">
                                Kembali
                            </button>
                            <form action="{{ route('kasir.reset-pelanggan.reset', $pelanggan->id_user) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="w-full py-2.5 px-4 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-xl transition cursor-pointer">
                                    Ya, Reset Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Ketentuan Keamanan Singkat -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-gray-50 p-4 rounded-xl">
                <p class="text-xs font-bold text-gray-900">&#10003; Proses Instan di Tempat</p>
                <p class="text-[11px] text-gray-500 mt-1">Password sementara langsung aktif seketika tanpa memerlukan
                    konfirmasi email.</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-xl">
                <p class="text-xs font-bold text-gray-900">&#128274; Wajib Ganti Sandi</p>
                <p class="text-[11px] text-gray-500 mt-1">Pelanggan wajib memperbarui sandi pribadi pada layar pertama
                    setelah berhasil masuk.</p>
            </div>
        </div>
    </div>

    <script>
        function salinPassword() {
            const teks = document.getElementById('teksPasswordSementara')?.textContent.trim();
            if (!teks) return;
            navigator.clipboard.writeText(teks).then(() => {
                const label = document.getElementById('labelSalin');
                label.textContent = 'Tersalin!';
                setTimeout(() => label.textContent = 'Salin Password', 2000);
            });
        }
    </script>
@endsection
