<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - Kedai Kopi Senja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4 antialiased">

    <section class="w-full max-w-[460px]">
        <div class="bg-white rounded-xl border border-gray-200/80 shadow-xs p-8">
            
            <!-- Header Card -->
            <div class="mb-6">
                <h1 class="text-xl font-bold tracking-tight text-gray-900">
                    Ganti Password
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Perbarui kata sandi akun {{ ucfirst(strtolower(Auth::user()->role)) }} Anda.
                </p>
            </div>

            <!-- Alert Peringatan Wajib Ganti Password -->
            @if (session('warning'))
                <div class="p-3 mb-5 text-xs text-amber-800 rounded-lg bg-amber-50 border border-amber-200" role="alert">
                    {{ session('warning') }}
                </div>
            @endif

            <!-- Form Ganti Password -->
            <form action="{{ route('password.change.update') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Kata Sandi Saat Ini -->
                <div>
                    <label for="password_lama" class="block mb-1.5 text-xs font-bold text-gray-800">
                        Kata Sandi Saat Ini
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            name="password_lama"
                            id="password_lama"
                            placeholder="Masukkan kata sandi saat ini"
                            required
                            autofocus
                            class="bg-gray-100/90 border-0 text-gray-900 text-xs rounded-lg focus:ring-2 focus:ring-gray-800 focus:bg-white block w-full pl-3.5 pr-10 py-3 placeholder-gray-400 transition @error('password_lama') ring-2 ring-red-500 @enderror"
                        >
                        <button
                            type="button"
                            onclick="togglePassword('password_lama', this)"
                            aria-label="Tampilkan atau sembunyikan kata sandi saat ini"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-500 hover:text-gray-800 cursor-pointer"
                        >
                            <svg class="eye-open w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg class="eye-closed w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password_lama')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kata Sandi Baru -->
                <div>
                    <label for="password" class="block mb-1.5 text-xs font-bold text-gray-800">
                        Kata Sandi Baru
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Minimal 8 karakter"
                            required
                            class="bg-gray-100/90 border-0 text-gray-900 text-xs rounded-lg focus:ring-2 focus:ring-gray-800 focus:bg-white block w-full pl-3.5 pr-10 py-3 placeholder-gray-400 transition @error('password') ring-2 ring-red-500 @enderror"
                        >
                        <button
                            type="button"
                            onclick="togglePassword('password', this)"
                            aria-label="Tampilkan atau sembunyikan kata sandi baru"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-500 hover:text-gray-800 cursor-pointer"
                        >
                            <svg class="eye-open w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg class="eye-closed w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    <p class="mt-1.5 text-[11px] text-gray-500">Gunakan minimal 8 karakter.</p>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi Kata Sandi Baru  -->
                <div>
                    <label for="password_confirmation" class="block mb-1.5 text-xs font-bold text-gray-800">
                        Konfirmasi Kata Sandi Baru
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            placeholder="Ulangi kata sandi baru"
                            required
                            class="bg-gray-100/90 border-0 text-gray-900 text-xs rounded-lg focus:ring-2 focus:ring-gray-800 focus:bg-white block w-full pl-3.5 pr-10 py-3 placeholder-gray-400 transition"
                        >
                        <button
                            type="button"
                            onclick="togglePassword('password_confirmation', this)"
                            aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-500 hover:text-gray-800 cursor-pointer"
                        >
                            <svg class="eye-open w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg class="eye-closed w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Button Batal & Simpan Kata Sandi -->
                <div class="flex items-center justify-end gap-4 pt-4">
                    <a href="{{ strtolower(Auth::user()->role) === 'manajer' ? route('manajer.dashboard') : route('kasir.pesanan.create') }}"
                       class="text-xs font-bold text-gray-800 hover:text-gray-600 px-3 py-2.5 transition">
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="text-white bg-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-semibold rounded-lg text-xs px-5 py-2.5 transition cursor-pointer"
                    >
                        Simpan Kata Sandi
                    </button>
                </div>
            </form>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>
</body>
</html>