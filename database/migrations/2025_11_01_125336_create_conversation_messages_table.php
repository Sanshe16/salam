<?php

use App\Models\ConversationParticipant;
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
        Schema::create('conversation_messages', function (Blueprint $table) {
            $table->id();
            $table->string('_id')->nullable()->unique();
            $table->foreignIdFor(ConversationParticipant::class);
            $table->bigInteger('index')->default(0);
            $table->text('content');
            $table->string('type')->default('text');
            $table->morphs('replyable');
            $table->tinyInteger('is_unsent')->default(0); // 0 = not unsent, 1 = unsent
            $table->tinyInteger('is_delivered')->default(0); // 0 = not delivered, 1 = delivered
            $table->tinyInteger('is_read')->default(0); // 0 = not read, 1 = read
            $table->tinyInteger('is_forwarded')->default(0); // 0 = not forwarded, 1 = forwarded
            $table->bigInteger('parent_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversation_messages');
    }
};
