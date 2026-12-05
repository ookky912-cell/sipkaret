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
        Schema::table('chat_messages', function (Blueprint $table): void {
            if (! Schema::hasColumn('chat_messages', 'is_view_once')) {
                $table->boolean('is_view_once')->default(false)->after('attachment_meta_encrypted');
            }
            if (! Schema::hasColumn('chat_messages', 'view_once_opened_at')) {
                $table->timestamp('view_once_opened_at')->nullable()->after('is_view_once');
            }
            if (! Schema::hasColumn('chat_messages', 'deleted_for_everyone_at')) {
                $table->timestamp('deleted_for_everyone_at')->nullable()->after('edited_at');
            }
            if (! Schema::hasColumn('chat_messages', 'deleted_for_petani')) {
                $table->boolean('deleted_for_petani')->default(false)->after('deleted_for_everyone_at');
            }
            if (! Schema::hasColumn('chat_messages', 'deleted_for_pengepul')) {
                $table->boolean('deleted_for_pengepul')->default(false)->after('deleted_for_petani');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table): void {
            $columns = array_filter([
                Schema::hasColumn('chat_messages', 'is_view_once') ? 'is_view_once' : null,
                Schema::hasColumn('chat_messages', 'view_once_opened_at') ? 'view_once_opened_at' : null,
                Schema::hasColumn('chat_messages', 'deleted_for_everyone_at') ? 'deleted_for_everyone_at' : null,
                Schema::hasColumn('chat_messages', 'deleted_for_petani') ? 'deleted_for_petani' : null,
                Schema::hasColumn('chat_messages', 'deleted_for_pengepul') ? 'deleted_for_pengepul' : null,
            ]);

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
