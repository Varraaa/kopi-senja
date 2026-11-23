<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_menu',
        'id_bahan',
        'takaran'
    ];

    protected function casts(): array
    {
        return [
            'takaran' => 'float'
        ];
    }

    // satu baris resep ini milik satu menu, dan juga milik satu bahan
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }
}
