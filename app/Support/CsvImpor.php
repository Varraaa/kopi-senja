<?php

namespace App\Support;

use RuntimeException;

/**
 * Alat pembersih data CSV: baca berkas, rapikan nama, normalkan satuan, ubah angka, cocokkan nama.
 * Murni PHP (tanpa database) supaya mudah diuji.
 */
class CsvImpor
{
    // Kemiripan nama minimal (persen) agar salah ketik dianggap bahan yang sama
    public const AMBANG_MIRIP = 80.0;

    /**
     * Baca CSV menjadi daftar baris [kolom => nilai]. Nama kolom diubah ke huruf kecil.
     * Menangani BOM, akhir baris Windows (CRLF), baris kosong, dan pemisah , atau ;
     */
    public static function baca(string $path): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("Berkas tidak ditemukan: {$path}");
        }

        $isi = (string) file_get_contents($path);
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', $isi);

        $baris = preg_split('/\r\n|\r|\n/', $isi);
        $baris = array_values(array_filter($baris, fn ($b) => trim($b) !== ''));

        if (empty($baris)) {
            return [];
        }

        $pemisah = substr_count($baris[0], ';') > substr_count($baris[0], ',') ? ';' : ',';
        $header  = array_map(
            fn ($h) => mb_strtolower(trim($h)),
            str_getcsv(array_shift($baris), $pemisah, '"', '')
        );

        $hasil = [];
        foreach ($baris as $i => $b) {
            $kolom = array_map('trim', str_getcsv($b, $pemisah, '"', ''));
            $kolom = array_slice(array_pad($kolom, count($header), ''), 0, count($header));

            $hasil[] = array_combine($header, $kolom) + ['_baris' => $i + 2];   // +2: baris judul = 1
        }

        return $hasil;
    }

    // Spasi di awal/akhir dibuang, spasi ganda menjadi satu
    public static function rapikan(string $nama): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $nama));
    }

    // Kunci pembanding: huruf kecil + dirapikan (huruf besar/kecil dan spasi dianggap sama)
    public static function kunci(string $nama): string
    {
        return mb_strtolower(self::rapikan($nama));
    }

    /**
     * Satuan apa pun -> [satuan dasar, faktor pengali]. Tidak dikenal -> null.
     * kg -> g x1000 ; liter -> ml x1000 ; g, ml, pcs tetap.
     */
    public static function satuan(string $satuan): ?array
    {
        return match (mb_strtolower(trim($satuan))) {
            'kg', 'kilogram'            => ['g', 1000],
            'g', 'gr', 'gram'           => ['g', 1],
            'l', 'lt', 'liter', 'litre' => ['ml', 1000],
            'ml', 'mililiter'           => ['ml', 1],
            'pcs', 'pc', 'buah'         => ['pcs', 1],
            default                     => null,
        };
    }

    // "1.5" atau "1,5" -> 1.5. Selain angka (huruf, kosong) -> null.
    public static function angka(string $teks): ?float
    {
        $teks = trim($teks);

        if (! preg_match('/^\d+([.,]\d+)?$/', $teks)) {
            return null;
        }

        return (float) str_replace(',', '.', $teks);
    }

    /**
     * Cocokkan nama ke daftar kandidat [id => nama].
     * 1) cocok persis (setelah dirapikan), 2) kemiripan terbaik >= AMBANG_MIRIP (similar_text).
     * Hasil: ['id' => ?, 'cara' => 'persis'|'mirip'|null, 'skor' => float, 'terdekat' => ?string]
     */
    public static function cocokkan(string $nama, array $kandidat): array
    {
        $target = self::kunci($nama);

        foreach ($kandidat as $id => $n) {
            if (self::kunci($n) === $target) {
                return ['id' => $id, 'cara' => 'persis', 'skor' => 100.0, 'terdekat' => $n];
            }
        }

        $idTerbaik = null;
        $skor = 0.0;
        foreach ($kandidat as $id => $n) {
            similar_text($target, self::kunci($n), $persen);
            if ($persen > $skor) {
                $skor = $persen;
                $idTerbaik = $id;
            }
        }

        $terdekat = $idTerbaik !== null ? $kandidat[$idTerbaik] : null;

        if ($idTerbaik !== null && $skor >= self::AMBANG_MIRIP) {
            return ['id' => $idTerbaik, 'cara' => 'mirip', 'skor' => $skor, 'terdekat' => $terdekat];
        }

        return ['id' => null, 'cara' => null, 'skor' => $skor, 'terdekat' => $terdekat];
    }
}