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
        if (Schema::hasTable('chat_messages')) {
            Schema::table('chat_messages', function (Blueprint $table): void {
                $table->text('body')->nullable()->change();

                if (! Schema::hasColumn('chat_messages', 'attachment_path')) {
                    $table->string('attachment_path')->nullable()->after('offer_price');
                }
                if (! Schema::hasColumn('chat_messages', 'attachment_name')) {
                    $table->string('attachment_name')->nullable()->after('attachment_path');
                }
                if (! Schema::hasColumn('chat_messages', 'attachment_mime')) {
                    $table->string('attachment_mime', 120)->nullable()->after('attachment_name');
                }
                if (! Schema::hasColumn('chat_messages', 'attachment_size')) {
                    $table->unsignedBigInteger('attachment_size')->nullable()->after('attachment_mime');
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
                foreach (['attachment_size', 'attachment_mime', 'attachment_name', 'attachment_path'] as $col) {
                    if (Schema::hasColumn('chat_messages', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
