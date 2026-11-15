<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Kedai Kopi Senja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
</head>

<body class="bg-gray-50 antialiased text-gray-800">

    <!-- Tombol Hamburger Mobile -->
    <div class="sm:hidden flex items-center justify-between bg-white border-b border-gray-200 px-4 py-3">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-gray-900 flex items-center justify-center p-1.5">
                <img src="{{ asset('images/Logo-Kafe.png') }}" alt="Logo" class="w-full h-full object-contain">
            </div>
            <span class="font-bold text-gray-900 text-sm">Kedai Kopi Senja</span>
        </div>
        <button data-drawer-target="sidebar-kafe" data-drawer-toggle="sidebar-kafe" aria-controls="sidebar-kafe"
            type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg hover:bg-gray-100">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path clip-rule="evenodd" fill-rule="evenodd"
                    d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                </path>
            </svg>
        </button>
    </div>

    <!-- Sidebar -->
    <aside id="sidebar-kafe"
        class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0 bg-white border-r border-gray-200 flex flex-col justify-between"
        aria-label="Sidebar">
        <div class="px-4 py-5 overflow-y-auto">
            <!-- Brand Header -->
            <a href="{{ Auth::user()->role === 'Manajer' ? route('manajer.dashboard') : route('kasir.dashboard') }}"
                class="flex items-center gap-3 px-2 mb-7">
                <div class="w-9 h-9 rounded-lg bg-gray-900 flex items-center justify-center p-1.5 shrink-0">
                    <img src="{{ asset('images/Logo-Kafe.png') }}" alt="Logo Kedai Kopi Senja"
                        class="w-full h-full object-contain">
                </div>
                <span class="text-base font-bold tracking-tight text-gray-900">Kedai Kopi Senja</span>
            </a>

            <!-- MENU MANAJER -->
            @if (Auth::user()->role === 'Manajer')
                <div class="px-2.5 mb-2 text-[11px] font-semibold tracking-wider text-gray-400 uppercase">MENU MANAJER
                </div>
                <ul class="space-y-1 font-medium text-sm">
                    <li>
                        <a href="{{ route('manajer.dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('manajer.dashboard') ? 'bg-gray-200/80 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z" />
                            </svg>
                            <span>Dashboard &amp; Laporan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ Route::has('manajer.menu.index') ? route('manajer.menu.index') : '#' }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('manajer.menu.*') ? 'bg-gray-200/80 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                            <span>Menu &amp; Resep</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ Route::has('manajer.bahan.index') ? route('manajer.bahan.index') : '#' }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('manajer.bahan.*') ? 'bg-gray-200/80 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                            </svg>
                            <span>Bahan Baku</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ Route::has('manajer.stok-masuk.index') ? route('manajer.stok-masuk.index') : '#' }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('manajer.stok-masuk.*') ? 'bg-gray-200/80 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            <span>Stok Masuk</span>
                        </a>
                    </li>
                </ul>
            @endif

            <!-- MENU KASIR -->
            @if (Auth::user()->role === 'Kasir')
                <div class="px-2.5 mb-2 text-[11px] font-semibold tracking-wider text-gray-400 uppercase">MENU KASIR
                </div>
                <ul class="space-y-1 font-medium text-sm">
                    <li>
                        <a href="{{ route('kasir.dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('kasir.dashboard') ? 'bg-gray-200/80 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z" />
                            </svg>
                            <span>Buat Pesanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ Route::has('kasir.antrean.index') ? route('kasir.antrean.index') : '#' }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('kasir.antrean.*') ? 'bg-gray-200/80 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
                            </svg>
                            <span>Antrean Pesanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ Route::has('kasir.reset-pelanggan.index') ? route('kasir.reset-pelanggan.index') : '#' }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('kasir.reset-pelanggan.*') ? 'bg-gray-200/80 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                            <span>Reset Password Pelanggan</span>
                        </a>
                    </li>
                </ul>
            @endif
        </div>

        <!-- Bagian Bawah: Profil, Ganti Password & Keluar -->
        <div class="p-4 bg-gray-100/80 border-t border-gray-200 space-y-2.5">
            <div class="flex items-center gap-3 px-1 mb-3">
                <div class="w-9 h-9 rounded-full bg-gray-900 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-gray-900 truncate capitalize">{{ Auth::user()->username }}</p>
                    <p class="text-xs text-gray-500 truncate">
                        {{ Auth::user()->role === 'Manajer' ? 'Manajer Kedai' : 'Kasir Outlet' }}</p>
                </div>
            </div>

            <a href="{{ route('password.change.form') }}"
                class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                <svg class="w-3.5 h-3.5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                </svg>
                <span>Ganti Password</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-red-600 bg-red-100/80 hover:bg-red-200/70 rounded-lg transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="p-6 sm:ml-64 min-h-screen">
        @if (session('success'))
            <div class="p-4 mb-5 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-200">
                {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-4 mb-5 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
                {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
</body>

</html>
