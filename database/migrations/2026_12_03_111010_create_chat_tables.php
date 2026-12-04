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
        if (! Schema::hasTable('chat_conversations')) {
            Schema::create('chat_conversations', function (Blueprint $table): void {
                $table->increments('id_conversation');
                $table->unsignedInteger('petani_id');
                $table->unsignedInteger('pengepul_id');
                $table->timestamp('last_message_at')->nullable();
                $table->timestamps();

                $table->unique(['petani_id', 'pengepul_id'], 'uq_chat_petani_pengepul');
                $table->index(['petani_id', 'last_message_at'], 'idx_chat_conv_petani_last');
                $table->index(['pengepul_id', 'last_message_at'], 'idx_chat_conv_pengepul_last');

                $table->foreign('petani_id', 'fk_chat_conv_petani')
                    ->references('id_user')
                    ->on('users')
                    ->cascadeOnDelete();

                $table->foreign('pengepul_id', 'fk_chat_conv_pengepul')
                    ->references('id_user')
                    ->on('users')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('chat_messages')) {
            Schema::create('chat_messages', function (Blueprint $table): void {
                $table->increments('id_message');
                $table->unsignedInteger('id_conversation');
                $table->unsignedInteger('sender_id');
                $table->text('body');
                $table->decimal('offer_kg', 8, 2)->nullable();
                $table->decimal('offer_price', 10, 2)->nullable();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();

                $table->index(['id_conversation', 'id_message'], 'idx_chat_msg_conv_id');
                $table->index(['id_conversation', 'sender_id', 'read_at'], 'idx_chat_msg_unread');

                $table->foreign('id_conversation', 'fk_chat_msg_conversation')
                    ->references('id_conversation')
                    ->on('chat_conversations')
                    ->cascadeOnDelete();

                $table->foreign('sender_id', 'fk_chat_msg_sender')
                    ->references('id_user')
                    ->on('users')
                    ->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_conversations');
    }
};
