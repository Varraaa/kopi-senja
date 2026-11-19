<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_user',
        'nomorMeja',
        'metodeBayar',
        'status',
        'subtotal',
        'diskon',
        'serviceCharge',
        'pajak',
        'total',
        'dibuatPada',
        'dibatalkanPada',
    ];

    protected function casts(): array
    {
        return [
            'nomorMeja' => 'integer',
            'subtotal' => 'float',
            'diskon' => 'float',
            'serviceCharge' => 'float',
            'pajak' => 'float',
            'total' => 'float',
            'dibuatPada' => 'datetime',
            'dibatalkanPada' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function items()
    {
        return $this->hasMany(ItemPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function bahanTerpotong()
    {
        return $this->hasMany(PesananBahan::class, 'id_pesanan', 'id_pesanan');
    }

    public function isDibatalkan(): bool
    {
        return !is_null($this->dibatalkanPada);
    }

}
