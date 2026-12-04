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
        Schema::table('cuaca', function (Blueprint $table): void {
            $table->decimal('suhu', 4, 1)->nullable()->after('kondisi_cuaca');
            $table->unsignedTinyInteger('kelembapan')->nullable()->after('suhu');
            $table->decimal('kecepatan_angin', 4, 1)->nullable()->after('kelembapan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cuaca', function (Blueprint $table): void {
            $table->dropColumn(['suhu', 'kelembapan', 'kecepatan_angin']);
        });
    }
};
