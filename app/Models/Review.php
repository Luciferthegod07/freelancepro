<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'client_user_id',
        'freelancer_user_id',
        'project_id',
        'rating',
        'comment',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_user_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}