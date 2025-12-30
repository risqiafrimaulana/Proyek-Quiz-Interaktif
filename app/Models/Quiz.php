<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'title',
        'slug',
        'description',
        'duration',
        'passing_score',
        'is_active',
        'instructions'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'duration' => 'integer',
        'passing_score' => 'integer',
    ];

    // Relationship ke Subject
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // Relationship ke Questions
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // Relationship ke Attempts
    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    // Get questions count
    public function getQuestionsCountAttribute()
    {
        return $this->questions()->count();
    }
}