<?php

namespace App\Support;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

/**
 * Fitur opsional O2: promo happy hour.
 * Diskon 20% untuk item kategori Minuman, pesanan dibuat pukul 14.00 sampai SEBELUM 16.00 (WIB).
 * Service 5% dan pajak 10% dihitung dari subtotal SETELAH diskon.
 */
class HappyHour
{
    public const KATEGORI    = 'Minuman';
    public const PERSEN      = 20;
    public const MULAI       = '1400';          // 14.00 (termasuk)
    public const SELESAI     = '1600';          // 16.00 (tidak termasuk)
    public const ZONA_WAKTU  = 'Asia/Jakarta';

    // Apakah waktu tersebut berada di jam happy hour? (null = sekarang)
    public static function aktif(?DateTimeInterface $waktu = null): bool
    {
        $w = $waktu
            ? DateTimeImmutable::createFromInterface($waktu)
            : new DateTimeImmutable('now');

        $hm = $w->setTimezone(new DateTimeZone(self::ZONA_WAKTU))->format('Hi');

        return $hm >= self::MULAI && $hm < self::SELESAI; //perbandingan, < 16.00 diskon mati
    }

    /**
     * Hitung rincian tagihan.
     * $subtotal        : jumlah harga semua item (sebelum diskon)
     * $subtotalMinuman : jumlah harga item kategori Minuman saja
     */
    public static function hitungTagihan(float $subtotal, float $subtotalMinuman, bool $happyHour): array
    {
        $diskon        = $happyHour ? round($subtotalMinuman * self::PERSEN / 100, 2) : 0.0;
        $setelahDiskon = $subtotal - $diskon;
        $serviceCharge = round($setelahDiskon * 0.05, 2);
        $pajak         = round(($setelahDiskon + $serviceCharge) * 0.10, 2);

        return [
            'subtotal'      => round($subtotal, 2),
            'diskon'        => $diskon,
            'serviceCharge' => $serviceCharge,
            'pajak'         => $pajak,
            'total'         => round($setelahDiskon + $serviceCharge + $pajak, 2),
        ];
    }
}
