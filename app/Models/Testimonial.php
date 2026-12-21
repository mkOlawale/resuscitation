<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'title', 'institution', 'avatar', 'quote', 'is_approved'];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean'];
    }
}