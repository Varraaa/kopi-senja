<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';
    protected $primaryKey = 'id_menu';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'hargaJual',
        'aktif'
    ];

    protected function casts(): array
    {
        return [
            'hargaJual' => 'float',
            'aktif' => 'boolean'
        ];
    }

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

    public function isHabis(): bool
    {
        if ($this->resep->isEmpty()) {
            return true;
        }

        foreach ($this->resep as $r) {
            if (!$r->bahan || $r->bahan->stok < $r->takaran) {
                return true;
            }
        }
        return false;
    }

    
    // Mengecek apakah menu aktif, memiliki resep, dan seluruh stok bahannya mencukupi minimal 1 porsi
     
    public function isTersedia(): bool
    {
        if (! $this->aktif || $this->resep->isEmpty()) {
            return false;
        }

        foreach ($this->resep as $item) {
            if (! $item->bahan || $item->bahan->stok < $item->takaran) {
                return false;
            }
        }

        return true;
    }



    public function bisaDipesan(): bool
    {
        return $this->aktif && $this->resep->isNotEmpty() && !$this->isHabis();
    }
}
