<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        return view('admin.notifications.index');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:2000'],
            'recipient_type' => ['required', 'in:all_students,instructors'],
        ]);

        $recipients = match ($validated['recipient_type']) {
            'all_students' => User::where('is_admin', false)->where('is_instructor', false)->get(),
            'instructors' => User::where('is_instructor', true)->get(),
        };

        $users = $recipients;
        \Illuminate\Support\Facades\Notification::send($users, new \App\Notifications\AnnouncementNotification(
            $validated['title'],
            $validated['message']
        ));

        return back()->with('success', 'Announcement sent to '.count($users).' recipient(s).');
    }
}