<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPesanan extends Model
{
    protected $table = 'item_pesanan';
    protected $primaryKey = 'id_item_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_menu',
        'jumlahPorsi',
        'ukuran', 
        'hargaJualSaatPesan'
    ];

    protected function casts(): array
    {
        return [
            'jumlahPorsi' => 'integer',
            'hargaJualSaatPesan' => 'float'
        ];
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }

    // Menghitung harga satu baris item
    public function hitungSubtotalItem(): float
    {
        return round($this->jumlahPorsi * $this->hargaJualSaatPesan, 2);
    }
}
