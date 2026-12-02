<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyesuaian_stok', function (Blueprint $table) {
            $table->id('id_penyesuaian');
            $table->unsignedBigInteger('id_bahan');
            $table->unsignedBigInteger('id_user')->nullable();
            $table->enum('jenis', ['Rusak', 'Opname']);
            $table->decimal('stokSebelum', 12, 2);
            $table->decimal('stokSesudah', 12, 2);
            $table->decimal('selisih', 12, 2);          // stokSesudah - stokSebelum (negatif = berkurang)
            $table->string('alasan', 255);              // wajib diisi
            $table->timestamp('dibuatPada')->useCurrent();

            $table->foreign('id_bahan')->references('id_bahan')->on('bahan')->onDelete('restrict');
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyesuaian_stok');
    }
};
