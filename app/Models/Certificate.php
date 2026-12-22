<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Certificate extends Model
{
    protected $fillable = [
        'user_id', 'course_id', 'certificate_number', 'verification_code',
        'issued_at', 'is_revoked', 'revoked_at', 'revoke_reason',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'is_revoked' => 'boolean',
            'revoked_at' => 'datetime',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function course() { return $this->belongsTo(Course::class); }

    public static function generateNumber(): string
    {
        $year = now()->year;
        $last = static::whereYear('created_at', $year)->count() + 1;
        return 'ARA-' . $year . '-' . str_pad($last, 6, '0', STR_PAD_LEFT);
    }

    public static function generateVerificationCode(): string
    {
        do {
            $code = strtoupper(Str::random(12));
        } while (static::where('verification_code', $code)->exists());
        return $code;
    }
}