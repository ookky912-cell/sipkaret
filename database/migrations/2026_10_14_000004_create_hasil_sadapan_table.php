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
        Schema::create('hasil_sadapan', function (Blueprint $table): void {
            $table->increments('id_hasil');
            $table->unsignedInteger('id_user');
            $table->date('tanggal');
            $table->decimal('jumlah_kg', 7, 2)->default(0);
            $table->string('catatan', 255)->nullable();

            $table->unique(['id_user', 'tanggal'], 'uq_hasil_user_tgl');

            $table->foreign('id_user', 'fk_hasil_user')
                ->references('id_user')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_sadapan');
    }
};
