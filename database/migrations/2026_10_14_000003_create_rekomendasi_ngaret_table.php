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
        Schema::create('rekomendasi_ngaret', function (Blueprint $table): void {
            $table->increments('id_rekomendasi');
            $table->unsignedInteger('id_cuaca')->unique('uq_rekomendasi_cuaca');
            $table->date('tanggal');
            $table->enum('rekomendasi', ['sadap', 'tunda']);
            $table->string('keterangan', 255)->nullable();

            $table->foreign('id_cuaca', 'fk_rekomendasi_cuaca')
                ->references('id_cuaca')
                ->on('cuaca')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_ngaret');
    }
};
