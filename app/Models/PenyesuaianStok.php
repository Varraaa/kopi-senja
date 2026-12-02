<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyesuaianStok extends Model
{
    protected $table = 'penyesuaian_stok';
    protected $primaryKey = 'id_penyesuaian';
    public $timestamps = false;

    protected $fillable = [
        'id_bahan',
        'id_user',
        'jenis',
        'stokSebelum',
        'stokSesudah',
        'selisih',
        'alasan',
        'dibuatPada',
    ];

    protected function casts(): array
    {
        return [
            'stokSebelum' => 'float',
            'stokSesudah' => 'float',
            'selisih'     => 'float',
            'dibuatPada'  => 'datetime',
        ];
    }

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
