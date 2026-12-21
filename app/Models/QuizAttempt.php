<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id', 'user_id', 'attempt_number', 'score', 'total_marks',
        'percentage', 'is_passed', 'is_graded', 'started_at', 'submitted_at',
        'time_spent_seconds',
    ];

    protected function casts(): array
    {
        return [
            'is_passed' => 'boolean',
            'is_graded' => 'boolean',
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function quiz() { return $this->belongsTo(Quiz::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function answers() { return $this->hasMany(QuizAttemptAnswer::class); }
}