<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkRequest extends Model
{
    protected $fillable = [
        'client_user_id',
        'title',
        'description',
        'budget',
        'deadline',
        'status',
        'selected_freelancer_id',
    ];
}