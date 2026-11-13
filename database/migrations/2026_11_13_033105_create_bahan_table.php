<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bahan', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->string('nama')->unique();
            $table->enum('satuanDasar', ['g', 'ml', 'pcs']);
            $table->decimal('stok', 12, 2)->default(0);
            $table->decimal('batasMinimum', 12, 2)->default(0);
            $table->decimal('hargaPerSatuanDasar', 12, 2)->default(0);
            $table->timestamp('hargaDiperbaruiPada')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan');
    }
};
