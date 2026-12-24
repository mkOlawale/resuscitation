<?php

namespace App\Support;

use Illuminate\Http\RedirectResponse;

class RedirectHelper
{
    public static function toDashboard($user): RedirectResponse
    {
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->is_instructor) {
            return redirect()->route('instructor.dashboard');
        }
        return redirect()->route('student.dashboard');
    }
}