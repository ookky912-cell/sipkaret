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
        if (! Schema::hasTable('user_device_sessions')) {
            Schema::create('user_device_sessions', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('id_user')->index();
                $table->string('session_id', 120)->unique();
                $table->string('device_name', 120);
                $table->string('ip_address', 45)->nullable();
                $table->timestamp('last_active_at')->nullable();
                $table->timestamp('revoked_at')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (Schema::hasTable('penjualan') && ! Schema::hasColumn('penjualan', 'deleted_at')) {
            Schema::table('penjualan', function (Blueprint $table): void {
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_device_sessions');

        if (Schema::hasTable('penjualan') && Schema::hasColumn('penjualan', 'deleted_at')) {
            Schema::table('penjualan', function (Blueprint $table): void {
                $table->dropSoftDeletes();
            });
        }
    }
};
