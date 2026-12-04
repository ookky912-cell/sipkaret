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
        if (Schema::hasTable('chat_messages') && ! Schema::hasColumn('chat_messages', 'edited_at')) {
            Schema::table('chat_messages', function (Blueprint $table): void {
                $table->timestamp('edited_at')->nullable()->after('read_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('chat_messages') && Schema::hasColumn('chat_messages', 'edited_at')) {
            Schema::table('chat_messages', function (Blueprint $table): void {
                $table->dropColumn('edited_at');
            });
        }
    }
};
