<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Staf - Kedai Kopi Senja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
</head>

<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4 antialiased">

    <section class="w-full max-w-[400px]">
        <div class="bg-white rounded-xl border border-gray-200/80 shadow-xs p-8">

            <!-- Ikon & Header -->
            <div class="flex flex-col items-center text-center mb-7">
                <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center p-2 mb-4 overflow-hidden">
                    <img src="{{ asset('images/Logo-Kafe.png') }}" alt="Logo Kedai Kopi Senja"
                        class="w-full h-full object-contain">
                </div>
                <h1 class="text-xl font-bold tracking-tight text-gray-900">
                    Masuk Staf
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Portal operasional Manajer &amp; Kasir
                </p>
            </div>

            <!-- Alert Session (Jika logout / sesi berakhir) -->
            @if (session('success'))
                <div class="p-3 mb-4 text-xs text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-200"
                    role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-3 mb-4 text-xs text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('login.proses') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Username -->
                <div>
                    <label for="username" class="block mb-1.5 text-xs font-semibold text-gray-800">
                        Username
                    </label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}"
                        placeholder="Masukkan username" required autofocus
                        class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-800 focus:border-gray-800 block w-full px-3.5 py-2.5 placeholder-gray-400 @error('username') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror">
                    @error('username')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label for="password" class="block mb-1.5 text-xs font-semibold text-gray-800">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" placeholder="Masukkan kata sandi" required
                            class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-800 focus:border-gray-800 block w-full pl-3.5 pr-10 py-2.5 placeholder-gray-400 @error('password') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror">
                        <button type="button" onclick="togglePassword()"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700 cursor-pointer">
                            
                            <!-- Ikon Mata Terbuka -->
                            <svg id="eye-open" class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>

                            <!-- Ikon Mata Tertutup -->
                            <svg id="eye-closed" class="w-4 h-4 hidden" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Button Masuk -->
                <div class="pt-2">
                    <button type="submit"
                        class="w-full text-white bg-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition cursor-pointer">
                        Masuk
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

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
