<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('item_pesanan', function (Blueprint $table) {
            // Ukuran porsi yang dipesan; item lama otomatis 'Reguler'
            $table->enum('ukuran', ['Reguler', 'Large'])->default('Reguler')->after('jumlahPorsi');
        });
    }

    public function down(): void
    {
        Schema::table('item_pesanan', function (Blueprint $table) {
            $table->dropColumn('ukuran');
        });
    }
};