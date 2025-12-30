<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'role',
        'nim',
        'bio',
        'skills',
        'github',
        'instagram',
        'email',
        'photo'
    ];

    protected $casts = [
        'skills' => 'array',
    ];
}