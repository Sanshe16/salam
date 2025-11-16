<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use App\Models\ConversationParticipant;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;

class ConversationMessage extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = 'conversation_messages';

    protected $fillable = [
        '_id',
        'conversation_participant_id',
        'index',
        'content',
        'type',
        'replyable_id',
        'replyable_type',
        'is_unsent',
        'is_delivered',
        'is_read',
        'is_forwarded',
        'parent_id',
    ];

    public function participant()
    {
        return $this->belongsTo(ConversationParticipant::class, 'conversation_participant_id');
    }

    public function reply()
    {
        return $this->morphOne(ConversationMessage::class, 'replyable');
    }

    public function replyable()
    {
        return $this->morphTo();
    }

    public function parent()
    {
        return $this->belongsTo(ConversationMessage::class, 'parent_id');
    }

    public function sender()
    {
        return $this->belongsTo(ConversationParticipant::class, 'participant_id');
    }

    public function read()
    {
        return $this->belongsToMany(ConversationParticipant::class, 'conversation_read_messages', 'conversation_message_id', 'conversation_participant_id')->withTimestamps();
    }

    public function delivered()
    {
        return $this->belongsToMany(ConversationParticipant::class, 'conversation_delivered_messages', 'conversation_message_id', 'conversation_participant_id')->withTimestamps();
    }

    public function intented()
    {
        return $this->belongsToMany(ConversationParticipant::class, 'message_intented_pariticpants', 'conversation_message_id', 'conversation_participant_id')->withTimestamps();
    }
}
