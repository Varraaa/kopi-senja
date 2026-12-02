@extends('layouts.sidebar')

@section('title', 'Reset Password Pelanggan')

@section('content')
    <div class="max-w-3xl mx-auto space-y-3">

        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Reset Password Pelanggan</h1>
                <p class="text-sm text-gray-500 mt-0.5">Bantu pelanggan yang lupa password dengan memberikan sandi sementara
                    secara langsung di kasir.</p>
            </div>
        </div>

        <!-- Pencarian Nomor HP Pelanggan -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200/90 shadow-2xs space-y-3">
            <div class="flex items-center justify-between">
                <label for="nomor_hp" class="text-xs font-bold text-gray-900">Nomor HP Pelanggan</label>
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
                        <h2 class="text-base font-bold text-gray-900">Akun Pelanggan Terverifikasi</h2>
                    </div>
                    <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-lg">Pelanggan
                        Terdaftar</span>
                </div>

                <!-- Box Info Akun -->
                <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-[10px] font-semibold tracking-wider text-gray-400 uppercase">Nomor Handphone</p>
                        <p class="text-base font-bold text-gray-900 mt-1">{{ $pelanggan->nomorHp }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold tracking-wider text-gray-400 uppercase">Tanggal Terdaftar</p>
                        <p class="text-sm font-semibold text-gray-800 mt-1">
                            {{ $pelanggan->created_at ? $pelanggan->created_at->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold tracking-wider text-gray-400 uppercase">Status Akun</p>
                        <span
                            class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">
                            Aktif
                        </span>
                    </div>
                </div>

                <!-- O5: email pelanggan (opsional) -->
                <form action="{{ route('kasir.reset-pelanggan.email', $pelanggan->id_user) }}" method="POST"
                    class="flex flex-col sm:flex-row sm:items-end gap-2">
                    @csrf
                    @method('PATCH')
                    <div class="flex-1">
                        <label class="block text-[10px] font-semibold tracking-wider text-gray-400 uppercase mb-1">Email (opsional)</label>
                        <input type="email" name="email" value="{{ old('email', $pelanggan->email) }}"
                            placeholder="Kosongkan bila pelanggan tidak punya email"
                            class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl">
                        @error('email')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-semibold rounded-xl cursor-pointer">
                        Simpan Email
                    </button>
                </form>

                <!-- Footer Card & Button Reset -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                    <p class="text-xs text-gray-500">Hanya lakukan reset atas permintaan langsung pelanggan yang
                        bersangkutan di gerai.</p>

                    <button type="button" onclick="bukaModalReset()"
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
                onclick="if(event.target === this) tutupModalReset()"
                class="!mt-0 hidden fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-[1px] p-4">
                <div class="relative w-full max-w-md bg-white rounded-2xl border border-gray-200 shadow-lg p-6 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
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
                        Reset password pelanggan <strong class="text-gray-900">{{ $pelanggan->nomorHp }}</strong>?
                        Password lama tidak akan berlaku lagi dan pelanggan wajib mengganti sandi saat login berikutnya.
                    </p>

                    <div class="grid grid-cols-2 gap-2.5 pt-2">
                        <button type="button" onclick="tutupModalReset()"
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
        @endif

        <!-- Ketentuan Keamanan Singkat -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-gray-50 p-4 rounded-xl">
                <p class="text-xs font-bold text-gray-900">Proses Instan di Tempat</p>
                <p class="text-[11px] text-gray-500 mt-1">Password sementara langsung aktif seketika tanpa memerlukan
                    konfirmasi email.</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-xl">
                <p class="text-xs font-bold text-gray-900">Wajib Ganti Sandi</p>
                <p class="text-[11px] text-gray-500 mt-1">Pelanggan wajib memperbarui sandi pribadi pada layar pertama
                    setelah berhasil masuk.</p>
            </div>
        </div>
    </div>

    <script>
        function bukaModalReset() {
            document.getElementById('modalKonfirmasiReset')?.classList.remove('hidden');
        }

        function tutupModalReset() {
            document.getElementById('modalKonfirmasiReset')?.classList.add('hidden');
        }

        function salinPassword() {
            const teks = document.getElementById('teksPasswordSementara')?.textContent.trim();
            if (!teks) return;
            navigator.clipboard.writeText(teks).then(() => {
                const label = document.getElementById('labelSalin');
                label.textContent = 'Tersalin!';
                setTimeout(() => label.textContent = 'Salin Password', 2000);
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                tutupModalReset();
            }
        });
    </script>
@endsection
