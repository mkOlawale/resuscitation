<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — Advance Resuscitation Academy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-navy-50 text-navy-900 min-h-screen">
    
<div class="min-h-screen grid lg:grid-cols-2">

    {{-- Left brand panel --}}
    <div class="hidden lg:flex relative bg-navy-900 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-25" style="background-image: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=1600&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
        <div class="relative z-10 flex flex-col justify-between p-12 w-full">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="w-9 h-9 rounded-lg bg-white/10 backdrop-blur flex items-center justify-center text-white font-bold">AR</span>
                <span class="font-bold text-white">Advance Resuscitation Academy</span>
            </a>

            <div>
                <p class="text-xs uppercase tracking-widest text-teal-300 font-semibold">Professional Medical Education</p>
                <h1 class="mt-4 text-4xl font-bold leading-tight">Continue your training.</h1>
                <p class="mt-4 text-navy-200 max-w-md leading-relaxed">
                    Access your courses, assessments, and certificates from one place. Evidence-based training for healthcare professionals.
                </p>
                <div class="mt-8 flex items-center gap-6 text-sm text-navy-300">
                    <span>✓ ATLS · BLS · ACLS</span>
                    <span>✓ Verified Certificates</span>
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

            <h2 class="text-2xl font-bold text-navy-900">Welcome back</h2>
            <p class="mt-2 text-sm text-navy-600">Sign in to continue your learning.</p>

            @if(session('status'))
                <x-alert type="success" class="mt-6">{{ session('status') }}</x-alert>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf

                <x-input name="email" type="email" label="Email address" required autofocus />
                <x-input name="password" type="password" label="Password" required />

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-navy-700">
                        <input type="checkbox" name="remember" class="rounded border-navy-300 text-teal-500 focus:ring-teal-500">
                        Remember me
                    </label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-medium text-teal-600 hover:text-teal-700">Forgot password?</a>
                    @endif
                </div>

                <x-button type="submit" variant="primary" class="w-full">Sign In</x-button>

                <p class="text-center text-sm text-navy-600">
                    New to the academy?
                    <a href="{{ route('register') }}" class="font-semibold text-teal-600 hover:text-teal-700">Create an account</a>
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