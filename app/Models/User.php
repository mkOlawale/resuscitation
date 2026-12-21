<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password',
        'is_admin', 'is_instructor',
        'phone', 'country', 'designation', 'institution',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_instructor' => 'boolean',
        ];
    }
    public function lessonProgressFor(int $lessonId): ?LessonProgress
{
    return LessonProgress::where('user_id', $this->id)->where('lesson_id', $lessonId)->first();
}

public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}
}