<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearningPath extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'slug', 'description', 'image', 'estimated_duration_hours', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'learning_path_courses')->withPivot('sort_order')->orderBy('pivot_sort_order');
    }
}