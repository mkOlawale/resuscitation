<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'instructor_id', 'title', 'slug',
        'short_description', 'description', 'overview',
        'learning_objectives', 'requirements', 'target_audience', 'what_you_learn',
        'thumbnail', 'banner', 'level', 'language', 'duration_minutes',
        'price', 'discount_price', 'is_free', 'is_published', 'is_featured',
        'seo_title', 'seo_description', 'access_duration_days',
    ];

    protected function casts(): array
    {
        return [
            'learning_objectives' => 'array',
            'requirements' => 'array',
            'target_audience' => 'array',
            'what_you_learn' => 'array',
            'is_free' => 'boolean',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function modules()
    {
        return $this->hasMany(CourseModule::class)->orderBy('sort_order');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    public function reviews()
{
    return $this->hasMany(CourseReview::class);
}

public function approvedReviews()
{
    return $this->hasMany(CourseReview::class)->where('is_approved', true);
}

public function averageRating(): float
{
    return round($this->approvedReviews()->avg('rating') ?? 0, 1);
}

public function getThumbnailUrlAttribute(): ?string
{
    if (!$this->thumbnail) return null;
    return str_starts_with($this->thumbnail, 'http') ? $this->thumbnail : \Storage::url($this->thumbnail);
}
public function quizzes()
{
    return $this->hasMany(Quiz::class);
}

public function payments()
{
    return $this->hasMany(Payment::class);
}
}