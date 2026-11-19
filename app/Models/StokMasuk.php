<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $table = 'stok_masuk';
    protected $primaryKey = 'id_stok_masuk';
    public $timestamps = false;

    protected $fillable = [
        'id_bahan',
        'tanggal',
        'jumlah'
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'jumlah' => 'float'
        ];
    }

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }
}
