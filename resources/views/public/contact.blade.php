@extends('layouts.public')

@section('title', 'Contact — Advance Resuscitation Academy')

@section('content')
<div class="bg-white border-b border-navy-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-3xl font-bold text-navy-900">Contact Us</h1>
        <p class="mt-2 text-navy-600">Questions about courses, enrolment, or partnership? Send us a message.</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid md:grid-cols-3 gap-8">
        <div class="md:col-span-2">
            <x-card>
                <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                    @csrf
                    <x-input name="name" label="Your Name" required />
                    <x-input name="email" type="email" label="Email Address" required />
                    <x-input name="subject" label="Subject" required />
                    <div class="space-y-1.5">
                        <label for="message" class="block text-sm font-medium text-navy-800">Message</label>
                        <textarea name="message" id="message" rows="5" required class="w-full rounded-lg border border-navy-200 px-3.5 py-2.5 text-sm text-navy-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none">{{ old('message') }}</textarea>
                        @error('message')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <x-button type="submit" variant="primary">Send Message</x-button>
                </form>
            </x-card>
        </div>
        <div class="space-y-4">
            <x-card>
                <h3 class="font-semibold text-navy-900">Email</h3>
                <p class="mt-1 text-sm text-navy-600">{{ \App\Models\SiteSetting::get('contact_email', 'admin@ara.test') }}</p>
            </x-card>
            <x-card>
                <h3 class="font-semibold text-navy-900">Phone</h3>
                <p class="mt-1 text-sm text-navy-600">{{ \App\Models\SiteSetting::get('contact_phone', '+234 800 000 0000') }}</p>
            </x-card>
            <x-card>
                <h3 class="font-semibold text-navy-900">Address</h3>
                <p class="mt-1 text-sm text-navy-600">{{ \App\Models\SiteSetting::get('contact_address', 'Lagos, Nigeria') }}</p>
            </x-card>
        </div>
    </div>
</div>
@endsection