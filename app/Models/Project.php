<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'client_id',
        'title',
        'description',
        'status',
        'budget',
        'deadline',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}