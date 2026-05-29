<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkRequestApplication extends Model
{
    protected $fillable = [
        'work_request_id',
        'freelancer_user_id',
        'message',
        'proposed_budget',
        'status',
    ];
}