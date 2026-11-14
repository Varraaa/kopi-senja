<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun Manajer
        User::updateOrCreate(
            ['username' => 'manajer'],
            [
                'role' => 'Manajer',
                'nomorHp' => null,
                'password' => Hash::make('manajer123'),
                'mustChangePassword' => false,
            ]
        );

        // Akun Kasir
        User::updateOrCreate(
            ['username' => 'kasir'],
            [
                'role' => 'Kasir',
                'nomorHp' => null,
                'password' => Hash::make('kasir123'),
                'mustChangePassword' => false,
            ]
        );

        // Akun Uji Pelanggan
        User::updateOrCreate(
            ['nomorHp' => '081234567890'],
            [
                'role' => 'Pelanggan',
                'username' => null,
                'password' => Hash::make('pelanggan123'),
                'mustChangePassword' => false,
            ]
        );
    }
}
