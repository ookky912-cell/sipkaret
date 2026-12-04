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
        Schema::create('cuaca', function (Blueprint $table): void {
            $table->increments('id_cuaca');
            $table->date('tanggal');
            $table->string('lokasi', 100);
            $table->enum('kondisi_cuaca', ['cerah', 'berawan', 'mendung', 'hujan']);
            $table->unsignedTinyInteger('prakiraan_hujan')->default(0);

            $table->unique(['tanggal', 'lokasi'], 'uq_cuaca_tgl_lokasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuaca');
    }
};
