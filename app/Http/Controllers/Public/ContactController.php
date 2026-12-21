<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('public.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'max:190'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $msg = ContactMessage::create($validated);

        try {
            Mail::to(config('mail.from.address'))->queue(new ContactMessageReceived($msg));
        } catch (\Throwable $e) {
            // Log but don't break submission
        }

        return back()->with('success', 'Thank you for your message. We will get back to you shortly.');
    }
}