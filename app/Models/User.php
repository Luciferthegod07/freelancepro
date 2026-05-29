<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'role',

    'status',

    'bio',
    'skills',
    'experience',

    'freelancer_category',

    'service_title',
    'service_description',

    'starting_price',
    'hourly_rate',

    'availability',

    'profile_image',

    'instagram_url',
    'linkedin_url',
    'github_url',
    'portfolio_url',

    'average_rating',
    'total_reviews',
])]

#[Hidden([
    'password',
    'remember_token',
])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',

            'starting_price' => 'decimal:2',
            'hourly_rate' => 'decimal:2',

            'average_rating' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image) {
            return asset('storage/' . $this->profile_image);
        }

        return 'https://ui-avatars.com/api/?name=' .
            urlencode($this->name) .
            '&background=6366f1&color=ffffff';
    }
}