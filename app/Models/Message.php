<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_user_id',
        'receiver_user_id',
        'message',
        'attachment',
        'attachment_name',
        'attachment_type',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_user_id');
    }

    public function getAttachmentUrlAttribute()
    {
        return $this->attachment
            ? asset('storage/' . $this->attachment)
            : null;
    }

    public function getIsImageAttribute()
    {
        return in_array(strtolower($this->attachment_type), [
            'jpg',
            'jpeg',
            'png',
            'webp',
            'gif',
        ]);
    }

    public function getIsVideoAttribute()
    {
        return in_array(strtolower($this->attachment_type), [
            'mp4',
            'mov',
            'webm',
        ]);
    }

    public function getIsPdfAttribute()
    {
        return strtolower($this->attachment_type) === 'pdf';
    }
}