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
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table): void {
                if (! Schema::hasColumn('users', 'e2ee_public_key')) {
                    $table->text('e2ee_public_key')->nullable()->after('biometric_credential_id');
                }
                if (! Schema::hasColumn('users', 'e2ee_encrypted_private_key')) {
                    $table->text('e2ee_encrypted_private_key')->nullable()->after('e2ee_public_key');
                }
                if (! Schema::hasColumn('users', 'e2ee_key_salt')) {
                    $table->string('e2ee_key_salt', 64)->nullable()->after('e2ee_encrypted_private_key');
                }
                if (! Schema::hasColumn('users', 'e2ee_key_iv')) {
                    $table->string('e2ee_key_iv', 64)->nullable()->after('e2ee_key_salt');
                }
                if (! Schema::hasColumn('users', 'e2ee_key_updated_at')) {
                    $table->timestamp('e2ee_key_updated_at')->nullable()->after('e2ee_key_iv');
                }
            });
        }

        if (Schema::hasTable('chat_messages')) {
            Schema::table('chat_messages', function (Blueprint $table): void {
                if (! Schema::hasColumn('chat_messages', 'is_e2ee')) {
                    $table->boolean('is_e2ee')->default(false)->after('body');
                }
                if (! Schema::hasColumn('chat_messages', 'attachment_meta_encrypted')) {
                    $table->text('attachment_meta_encrypted')->nullable()->after('attachment_size');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('chat_messages')) {
            Schema::table('chat_messages', function (Blueprint $table): void {
                foreach (['attachment_meta_encrypted', 'is_e2ee'] as $col) {
                    if (Schema::hasColumn('chat_messages', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table): void {
                foreach (['e2ee_key_updated_at', 'e2ee_key_iv', 'e2ee_key_salt', 'e2ee_encrypted_private_key', 'e2ee_public_key'] as $col) {
                    if (Schema::hasColumn('users', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
