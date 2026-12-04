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
        Schema::create('harga_getah', function (Blueprint $table): void {
            $table->increments('id_harga');
            $table->date('tanggal');
            $table->string('wilayah', 100)->default('Riau');
            $table->decimal('harga_per_kg', 10, 2);
            $table->string('sumber_harga', 100)->nullable();

            $table->unique(['tanggal', 'wilayah', 'sumber_harga'], 'uq_harga_tgl_wilayah_sumber');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harga_getah');
    }
};
