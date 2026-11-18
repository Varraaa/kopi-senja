<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $table = 'bahan';
    protected $primaryKey = 'id_bahan';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'satuanDasar',
        'stok',
        'batasMinimum',
        'hargaPerSatuanDasar',
        'hargaDiperbaruiPada'
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'float',
            'batasMinimum' => 'float',
            'hargaPerSatuanDasar' => 'float',
            'hargaDiperbaruiPada' => 'datetime'
        ];
    }

    public function resep()
    {
        return $this->hasMany(Resep::class, 'id_bahan', 'id_bahan');
    }

    public function stokMasuk()
    {
        return $this->hasMany(StokMasuk::class, 'id_bahan', 'id_bahan');
    }

    public function isMenipis(): bool
    {
        return $this->stok <= $this->batasMinimum;
    }

    public function bahanTerpotong()
    {
        return $this->hasMany(PesananBahan::class, 'id_pesanan', 'id_pesanan');
    }
}
