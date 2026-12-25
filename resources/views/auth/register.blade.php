<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account — Advance Resuscitation Academy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-navy-50 text-navy-900 min-h-screen">
    
<div class="min-h-screen grid lg:grid-cols-2">

    {{-- Left brand panel --}}
    <div class="hidden lg:flex relative bg-navy-900 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-25" style="background-image: url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?w=1600&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
        <div class="relative z-10 flex flex-col justify-between p-12 w-full">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="w-9 h-9 rounded-lg bg-white/10 backdrop-blur flex items-center justify-center text-white font-bold">AR</span>
                <span class="font-bold text-white">Advance Resuscitation Academy</span>
            </a>

            <div>
                <p class="text-xs uppercase tracking-widest text-teal-300 font-semibold">Join the Academy</p>
                <h1 class="mt-4 text-4xl font-bold leading-tight">Professional training.<br>Anywhere you are.</h1>
                <p class="mt-4 text-navy-200 max-w-md leading-relaxed">
                    Enrol in world-class resuscitation and emergency-care courses. Track your progress, complete assessments, and earn verifiable certificates.
                </p>
                <div class="mt-8 space-y-3 text-sm text-navy-200">
                    <p class="flex items-center gap-2"><span class="text-teal-400">✓</span> Instant access to free courses</p>
                    <p class="flex items-center gap-2"><span class="text-teal-400">✓</span> Secure payments via Paystack & Flutterwave</p>
                    <p class="flex items-center gap-2"><span class="text-teal-400">✓</span> Verifiable digital certificates</p>
                </div>
            </div>

            <p class="text-xs text-navy-400">&copy; {{ date('Y') }} Advance Resuscitation Academy</p>
        </div>
    </div>

    {{-- Right form --}}
    <div class="flex items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-md">
            <div class="lg:hidden mb-8 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                    <span class="w-9 h-9 rounded-lg bg-navy-800 flex items-center justify-center text-white font-bold">AR</span>
                    <span class="font-bold text-navy-900">Advance Resuscitation Academy</span>
                </a>
            </div>

            <h2 class="text-2xl font-bold text-navy-900">Create your account</h2>
            <p class="mt-2 text-sm text-navy-600">Start learning in under a minute.</p>

            <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
                @csrf

                <x-input name="name" label="Full name" required autofocus />
                <x-input name="email" type="email" label="Email address" required />
                <x-input name="password" type="password" label="Password" required />
                <x-input name="password_confirmation" type="password" label="Confirm password" required />

                <p class="text-xs text-navy-500 leading-relaxed">
                    By creating an account, you agree to our
                    <a href="{{ route('terms') }}" class="text-teal-600 hover:underline">Terms</a> and
                    <a href="{{ route('privacy') }}" class="text-teal-600 hover:underline">Privacy Policy</a>.
                </p>

                <x-button type="submit" variant="primary" class="w-full">Create Account</x-button>

                <p class="text-center text-sm text-navy-600">
                    Already registered?
                    <a href="{{ route('login') }}" class="font-semibold text-teal-600 hover:text-teal-700">Sign in</a>
                </p>
            </form>

            <p class="mt-8 text-center text-xs text-navy-400">
                <a href="{{ route('home') }}" class="hover:text-navy-600">← Back to home</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>