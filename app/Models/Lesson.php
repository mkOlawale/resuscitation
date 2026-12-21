<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'course_module_id', 'title', 'slug', 'type', 'content',
        'video_url', 'video_provider', 'duration_minutes',
        'sort_order', 'is_published', 'is_free_preview', 'is_mandatory',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_free_preview' => 'boolean',
            'is_mandatory' => 'boolean',
        ];
    }

    public function module()
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }
    public function attachments()
{
    return $this->hasMany(LessonAttachment::class);
}
public function bookmarks()
{
    return $this->hasMany(LessonBookmark::class);
}

public function notes()
{
    return $this->hasMany(LessonNote::class);
}
}