<?php

namespace App\Models;

use App\Models\User;
use App\Models\Conversation;
use App\Models\ConversationMessage;
use Illuminate\Database\Eloquent\Model;

class ConversationParticipant extends Model
{
    protected $table = 'conversation_participants';

    protected $fillable = [
        'conversation_id',
        'user_id',
        'role',
        'last_delivered_message_index',
        'last_delivered_at',
        'last_read_message_index',
        'last_read_at',
        'is_conversation_deleted',
        'conversation_deleted_at',
        'has_left_conversation',
        'is_muted',
        'is_archived',
        'added_by',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }

    public function messages()
    {
        return $this->hasMany(ConversationMessage::class, 'conversation_participant_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
