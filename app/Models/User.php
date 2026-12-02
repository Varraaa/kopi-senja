<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'role',
        'username',
        'nomorHp',
        'email',                // O5
        'password',
        'mustChangePassword',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'mustChangePassword' => 'bool',
        ];
    }

    // Relasi: Satu User dapat memiliki banyak Pesanan
    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_user', 'id_user');
    }

    // Helper pengecekan role
    public function isManajer(): bool
    {
        return $this->role == 'Manajer';
    }

    public function isKasir(): bool
    {
        return $this->role == 'Kasir';
    }

}
