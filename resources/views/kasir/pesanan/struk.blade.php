@extends('layouts.sidebar')

@section('title', 'Struk Pesanan')

@section('content')
    @php
        $kodeStruk =
            '#ORD-' . $pesanan->dibuatPada->format('Ymd') . '-' . str_pad($pesanan->id_pesanan, 3, '0', STR_PAD_LEFT);
    @endphp

    <div class="max-w-lg mx-auto py-4 space-y-5">
        <div class="bg-white p-6 rounded-2xl border border-gray-200/90 shadow-2xs space-y-5">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <h1 class="text-base font-bold text-gray-900">Pesanan Berhasil Dibuat</h1>
                </div>
                <span
                    class="bg-blue-50 text-blue-600 text-xs font-semibold px-2.5 py-0.5 rounded-md">{{ $pesanan->status }}</span>
            </div>

            <!-- Area Tampilan Struk -->
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 font-mono text-xs text-gray-700 space-y-3.5">
                <div class="text-center space-y-0.5">
                    <p class="text-sm font-bold tracking-widest text-gray-900">KEDAI KOPI SENJA</p>
                    <p class="text-[11px] text-gray-500">Jl. Senja Cerah No. 12, Terminal Kasir</p>
                </div>

                <div class="border-t border-dashed border-gray-300 pt-3 space-y-1">
                    <div class="flex justify-between"><span>No. Pesanan:</span><span
                            class="font-bold text-gray-900">{{ $kodeStruk }}</span></div>
                    <div class="flex justify-between"><span>No. Meja:</span><span class="font-bold text-gray-900">Meja
                            {{ $pesanan->nomorMeja }}</span></div>
                    <div class="flex justify-between"><span>Kasir:</span><span
                            class="capitalize">{{ $pesanan->user->username ?? Auth::user()->username }}</span></div>
                    <div class="flex justify-between">
                        <span>Waktu:</span><span>{{ $pesanan->dibuatPada->format('d M Y, H:i') }} WIB</span></div>
                    <div class="flex justify-between"><span>Pembayaran:</span><span
                            class="font-bold text-gray-900">{{ $pesanan->metodeBayar }}</span></div>
                </div>

                <div class="border-t border-dashed border-gray-300 pt-3 space-y-1.5">
                    @foreach ($pesanan->items as $it)
                        <div class="flex justify-between">
                            <span>{{ $it->menu->nama ?? 'Menu' }}@if ($it->ukuran === 'Large') (Large)@endif (x{{ $it->jumlahPorsi }})</span>
                            <span>Rp{{ number_format($it->hitungSubtotalItem(), 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-dashed border-gray-300 pt-3 space-y-1">
                    <div class="flex justify-between">
                        <span>Subtotal</span><span>Rp{{ number_format($pesanan->subtotal, 0, ',', '.') }}</span></div>
                    @if ($pesanan->diskon > 0)
                        <div class="flex justify-between"><span>Diskon Happy Hour (Minuman
                                20%)</span><span>-Rp{{ number_format($pesanan->diskon, 0, ',', '.') }}</span></div>
                    @endif
                    <div class="flex justify-between"><span>Service
                            (5%)</span><span>Rp{{ number_format($pesanan->serviceCharge, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Pajak PB1
                            (10%)</span><span>Rp{{ number_format($pesanan->pajak, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between pt-1.5 text-sm font-bold text-gray-900"><span>TOTAL
                            AKHIR</span><span>Rp{{ number_format($pesanan->total, 0, ',', '.') }}</span></div>
                </div>

                <p class="border-t border-double border-gray-300 pt-3 text-center text-[11px] text-gray-500">Terima kasih
                    atas kunjungan Anda</p>
            </div>

            <div>
                <a href="{{ route('kasir.pesanan.create') }}"
                    class="block w-full py-2.5 px-4 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-xl text-center transition">
                    Buat Pesanan Baru
                </a>
            </div>
        </div>
    </div>
@endsection
