<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';
    protected $primaryKey = 'id_menu';
    public $timestamps = false;

    public const KATEGORI = ['Minuman', 'Makanan'];

    protected $fillable = [
        'nama',
        'kategori',
        'hargaJual',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'hargaJual' => 'float',
            'aktif' => 'boolean',
        ];
    }

    // satu menu memiliki banyak baris resep
    public function resep()
    {
        return $this->hasMany(Resep::class, 'id_menu', 'id_menu');
    }

    public function itemPesanan()
    {
        return $this->hasMany(ItemPesanan::class, 'id_menu', 'id_menu');
    }

    public function hitungHPP(): float
    {
        $hpp = 0;

        foreach ($this->resep as $r) {
            if ($r->bahan) {
                $hpp += ($r->takaran * $r->bahan->hargaPerSatuanDasar);
            }
        }

        return round($hpp, 2);
    }

    public function hitungMargin(): float
    {
        return round($this->hargaJual - $this->hitungHPP(), 2);
    }

    // Mengecek apakah salah satu bahan baku pada resep tidak mencukupi untuk 1 porsi
    public function isHabis(): bool
    {
        if ($this->resep->isEmpty()) {
            return true;
        }

        foreach ($this->resep as $r) {
            if (!$r->bahan || $r->takaran <= 0 || $r->bahan->stok < $r->takaran) {
                return true;
            }
        }

        return false;
    }

    // Mengecek apakah menu aktif, memiliki resep, dan seluruh stok bahannya mencukupi minimal 1 porsi
    public function isTersedia(): bool
    {
        return $this->aktif && $this->resep->isNotEmpty() && !$this->isHabis();
    }

    // Alias pengecekan ketersediaan untuk validasi pemesanan di Kasir & Pelanggan
    public function bisaDipesan(): bool
    {
        return $this->isTersedia();
    }

    // Menghitung jumlah maksimal porsi yang dapat dibuat berdasarkan stok bahan terkecil
    public function maksimalPorsi(): int
    {
        if (!$this->isTersedia()) {
            return 0;
        }

        $porsiTersedia = [];

        foreach ($this->resep as $r) {
            $porsiTersedia[] = (int) floor($r->bahan->stok / $r->takaran);
        }

        return empty($porsiTersedia) ? 0 : min($porsiTersedia);
    }
}