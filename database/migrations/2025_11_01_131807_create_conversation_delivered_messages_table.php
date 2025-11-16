<?php

use App\Models\ConversationMessage;
use Illuminate\Support\Facades\Schema;
use App\Models\ConversationParticipant;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('conversation_delivered_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ConversationMessage::class);
            $table->foreignIdFor(ConversationParticipant::class);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversation_delivered_messages');
    }
};
