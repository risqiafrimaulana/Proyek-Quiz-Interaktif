<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'name',
        'description',
        'icon',
        'color_class'
    ];

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }
}