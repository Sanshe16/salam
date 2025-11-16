<?php

use App\Models\User;
use App\Models\Conversation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('conversation_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Conversation::class);
            $table->foreignIdFor(User::class);
            $table->tinyInteger('role')->default(0); // 0 = user, 1 = admin
            $table->tinyInteger('last_delivered_message_index')->default(0);
            $table->timestamp('last_delivered_at')->nullable();
            $table->tinyInteger('last_read_message_index')->default(0);
            $table->timestamp('last_read_at')->nullable();
            $table->tinyInteger('is_conversation_deleted')->default(0); // 0 = not deleted, 1 = deleted
            $table->timestamp('conversation_deleted_at')->nullable();
            $table->tinyInteger('has_left_conversation')->default(0); // 0 = not left, 1 = left
            $table->tinyInteger('is_muted')->default(0); // 0 = not muted, 1 = muted
            $table->tinyInteger('is_archived')->default(0); // 0 = not archived, 1 = archived
            $table->bigInteger('added_by')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversation_participants');
    }
};
