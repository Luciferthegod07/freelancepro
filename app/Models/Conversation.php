<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = [
        'client_user_id',
        'freelancer_user_id',
    ];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_user_id');
    }
}