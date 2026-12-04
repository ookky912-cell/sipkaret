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
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'nama_usaha')) {
                $table->string('nama_usaha', 120)->nullable()->after('kabupaten');
            }
            if (! Schema::hasColumn('users', 'harga_beli_per_kg')) {
                $table->decimal('harga_beli_per_kg', 10, 2)->nullable()->after('nama_usaha');
            }
            if (! Schema::hasColumn('users', 'alamat_lapak')) {
                $table->string('alamat_lapak', 200)->nullable()->after('harga_beli_per_kg');
            }
            if (! Schema::hasColumn('users', 'catatan_pembelian')) {
                $table->string('catatan_pembelian', 255)->nullable()->after('alamat_lapak');
            }
            if (! Schema::hasColumn('users', 'status_beli_aktif')) {
                $table->boolean('status_beli_aktif')->default(true)->after('catatan_pembelian');
            }
        });

        if (Schema::hasTable('harga_getah') && ! Schema::hasColumn('harga_getah', 'id_user')) {
            Schema::table('harga_getah', function (Blueprint $table): void {
                $table->unsignedInteger('id_user')->nullable()->after('id_harga');
                $table->foreign('id_user', 'fk_harga_getah_user')
                    ->references('id_user')
                    ->on('users')
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('harga_getah') && Schema::hasColumn('harga_getah', 'id_user')) {
            Schema::table('harga_getah', function (Blueprint $table): void {
                $table->dropForeign('fk_harga_getah_user');
                $table->dropColumn('id_user');
            });
        }

        Schema::table('users', function (Blueprint $table): void {
            $columns = array_values(array_filter(
                ['nama_usaha', 'harga_beli_per_kg', 'alamat_lapak', 'catatan_pembelian', 'status_beli_aktif'],
                fn (string $column): bool => Schema::hasColumn('users', $column),
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
