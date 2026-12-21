<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttemptAnswer extends Model
{
    protected $fillable = [
        'quiz_attempt_id', 'quiz_question_id', 'selected_option_ids',
        'text_answer', 'marks_awarded', 'is_correct', 'needs_manual_grading',
    ];

    protected function casts(): array
    {
        return [
            'selected_option_ids' => 'array',
            'is_correct' => 'boolean',
            'needs_manual_grading' => 'boolean',
        ];
    }

    public function attempt() { return $this->belongsTo(QuizAttempt::class, 'quiz_attempt_id'); }
    public function question() { return $this->belongsTo(QuizQuestion::class, 'quiz_question_id'); }
}