<?php

namespace App\Models;

use App\Models\ConversationMessage;
use App\Models\ConversationParticipant;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    const CONVERSATION_TYPE_INDIVIDUAL_PREFIX = 'Salam-Converastion-';
    const CONVERSATION_TYPE_GROUP_PREFIX = 'Salam-GroupConverastion-';

    const CONVERSATION_TYPE_INDIVIDUAL = 'individual';
    const CONVERSATION_TYPE_GROUP = 'group';

    const CONVERSATION_TYPE_GROUP_ROLE_ADMIN = 'admin';
    const CONVERSATION_TYPE_GROUP_ROLE_USER = 'user';

    protected $table = 'conversations';

    protected $fillable = [
        '_id',
        'name',
        'friendly_name',
        'display_picture',
        'type',
        'created_by',
    ];

    public function participants()
    {
        return $this->hasMany(ConversationParticipant::class, 'conversation_id');
    }

    public function messages()
    {
        return $this->hasManyThrough(
            ConversationMessage::class,
            ConversationParticipant::class,
            'conversation_id',
            'conversation_participant_id',
        );
    }
}
