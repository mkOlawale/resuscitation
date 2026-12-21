<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'course_id', 'course_module_id', 'lesson_id', 'title', 'instructions',
        'pass_percentage', 'time_limit_minutes', 'max_attempts',
        'randomize_questions', 'randomize_options',
        'show_results_immediately', 'show_explanations',
        'is_published', 'is_mandatory', 'is_final_exam',
    ];

    protected function casts(): array
    {
        return [
            'randomize_questions' => 'boolean',
            'randomize_options' => 'boolean',
            'show_results_immediately' => 'boolean',
            'show_explanations' => 'boolean',
            'is_published' => 'boolean',
            'is_mandatory' => 'boolean',
            'is_final_exam' => 'boolean',
        ];
    }

    public function course() { return $this->belongsTo(Course::class); }
    public function module() { return $this->belongsTo(CourseModule::class, 'course_module_id'); }
    public function lesson() { return $this->belongsTo(Lesson::class); }
    public function questions() { return $this->hasMany(QuizQuestion::class)->orderBy('sort_order'); }
    public function attempts() { return $this->hasMany(QuizAttempt::class); }

    public function totalMarks(): int
    {
        return $this->questions()->sum('marks');
    }
}