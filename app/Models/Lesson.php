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

public function getEmbedUrlAttribute(): ?string
{
    if (!$this->video_url) return null;

    $url = trim($this->video_url);

    // YouTube
    if ($this->video_provider === 'youtube' || str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
        // Already an embed URL
        if (str_contains($url, '/embed/')) return $url;

        // youtu.be/ID
        if (preg_match('/youtu\.be\/([A-Za-z0-9_-]{11})/', $url, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1];
        }
        // youtube.com/watch?v=ID
        if (preg_match('/[?&]v=([A-Za-z0-9_-]{11})/', $url, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1];
        }
        // youtube.com/shorts/ID
        if (preg_match('/shorts\/([A-Za-z0-9_-]{11})/', $url, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1];
        }
        return $url;
    }

    // Vimeo
    if ($this->video_provider === 'vimeo' || str_contains($url, 'vimeo.com')) {
        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $url, $m)) {
            return 'https://player.vimeo.com/video/'.$m[1];
        }
        return $url;
    }

    return $url;
}
}