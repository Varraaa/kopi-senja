<?php

namespace App\Support;


//  Fitur opsional O1: ukuran Reguler / Large untuk kategori Minuman
//  Large: harga +Rp5.000; takaran bahan g dan ml dikali 1,5; bahan pcs tidak berubah
class UkuranMinuman
{
    public const REGULER        = 'Reguler';
    public const LARGE          = 'Large';
    public const TAMBAHAN_HARGA = 5000;
    public const FAKTOR_TAKARAN = 1.5;

    // Harga satu porsi sesuai ukuran (Large = harga menu + 5.000)
    public static function harga(float $hargaDasar, string $ukuran): float
    {
        return $ukuran === self::LARGE ? $hargaDasar + self::TAMBAHAN_HARGA : $hargaDasar;
    }

    // Takaran bahan sesuai ukuran (hanya g dan ml yang dikali 1,5; pcs tetap)
    public static function takaran(float $takaran, ?string $satuanDasar, string $ukuran): float
    {
        if ($ukuran === self::LARGE && in_array($satuanDasar, ['g', 'ml'], true)) {
            return round($takaran * self::FAKTOR_TAKARAN, 2);
        }

        return $takaran;
    }
}