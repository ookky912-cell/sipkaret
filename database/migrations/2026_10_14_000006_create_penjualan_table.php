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
        Schema::create('penjualan', function (Blueprint $table): void {
            $table->increments('id_penjualan');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_harga')->nullable();
            $table->date('tanggal_jual');
            $table->decimal('jumlah_kg', 7, 2);
            $table->decimal('harga_per_kg', 10, 2);
            $table->string('nama_pembeli', 100)->nullable();
            $table->decimal('total', 14, 2);

            $table->index(['id_user', 'tanggal_jual'], 'idx_penjualan_user_tgl');

            $table->foreign('id_user', 'fk_penjualan_user')
                ->references('id_user')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_harga', 'fk_penjualan_harga')
                ->references('id_harga')
                ->on('harga_getah')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
