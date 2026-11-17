<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananBahan extends Model
{
    protected $table = 'pesanan_bahan';
    public $primaryKey = 'id_pesanan_bahan';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_bahan',
        'jumlah'
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'float'
        ];
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }
}
