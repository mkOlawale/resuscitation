<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Advance Resuscitation Academy')</title>
    <meta name="description" content="@yield('meta_description', 'Professional medical education: ATLS, BLS, ACLS, ITLS, CPR, and Patient Safety courses for healthcare providers.')">
    <meta property="og:title" content="@yield('title', 'Advance Resuscitation Academy')">
    <meta property="og:description" content="@yield('meta_description', 'Professional medical education for healthcare providers.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="font-sans antialiased bg-navy-50 text-navy-900 min-h-screen flex flex-col pb-16 lg:pb-0">
@include('components.page-loader')
{{-- NAV --}}
<header x-data="{ coursesOpen: false }" class="bg-white border-b border-navy-100 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-navy-800 flex items-center justify-center text-white font-bold text-sm">AR</span>
                <span class="font-bold text-navy-900 text-sm sm:text-base">Advance Resuscitation Academy</span>
            </a>

            <nav class="hidden lg:flex items-center gap-6">
                <div class="relative" @mouseenter="coursesOpen = true" @mouseleave="coursesOpen = false">
                    <button class="text-sm font-medium text-navy-700 hover:text-teal-600 flex items-center gap-1">
                        Courses
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="coursesOpen" x-transition class="absolute left-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-navy-100 p-4 z-50">
                        <a href="{{ route('courses.index') }}" class="block px-3 py-2 text-sm font-semibold text-teal-600 hover:bg-navy-50 rounded-lg">All Courses</a>
                        @foreach(\App\Models\Category::orderBy('sort_order')->take(8)->get() as $cat)
                            <a href="{{ route('categories.show', $cat->slug) }}" class="block px-3 py-2 text-sm text-navy-700 hover:bg-navy-50 rounded-lg">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('learning-paths.index') }}" class="text-sm font-medium text-navy-700 hover:text-teal-600">Learning Paths</a>
                <a href="{{ route('about') }}" class="text-sm font-medium text-navy-700 hover:text-teal-600">About</a>
                <a href="{{ route('contact') }}" class="text-sm font-medium text-navy-700 hover:text-teal-600">Contact</a>
            </nav>

            <div class="hidden lg:flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : (auth()->user()->is_instructor ? route('instructor.dashboard') : route('student.dashboard')) }}" class="text-sm font-medium text-navy-700 hover:text-teal-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-navy-700 hover:text-teal-600">Login</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium text-white bg-navy-800 px-4 py-2 rounded-lg hover:bg-navy-900">Register</a>
                @endauth
                <a href="{{ route('courses.index') }}" class="text-sm font-medium text-white bg-teal-500 px-4 py-2 rounded-lg hover:bg-teal-600">Explore Courses</a>
            </div>
        </div>
    </div>
</header>

<main class="flex-1">
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <x-alert type="success">{{ session('success') }}</x-alert>
        </div>
    @endif
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="bg-navy-900 text-navy-200 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-white font-bold text-lg">Advance Resuscitation Academy</h3>
                <p class="mt-3 text-sm text-navy-300">Professional medical education for resuscitation, emergency medicine, and critical care.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wide">Courses</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach(\App\Models\Category::orderBy('sort_order')->take(6)->get() as $cat)
                        <li><a href="{{ route('categories.show', $cat->slug) }}" class="text-navy-300 hover:text-white">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wide">Resources</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('learning-paths.index') }}" class="text-navy-300 hover:text-white">Learning Paths</a></li>
                    <li><a href="{{ route('about') }}" class="text-navy-300 hover:text-white">About</a></li>
                    <li><a href="{{ route('contact') }}" class="text-navy-300 hover:text-white">Contact</a></li>
                    <li><a href="{{ route('privacy') }}" class="text-navy-300 hover:text-white">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="text-navy-300 hover:text-white">Terms & Conditions</a></li>
                    <li><a href="{{ route('refund') }}" class="text-navy-300 hover:text-white">Refund Policy</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wide">Newsletter</h4>
                <p class="mt-4 text-sm text-navy-300">Stay updated with new courses and resources.</p>
                <form method="POST" action="{{ route('newsletter.store') }}" class="mt-3 space-y-2">
                    @csrf
                    <input type="email" name="email" placeholder="you@example.com" required class="w-full rounded-lg bg-navy-800 border border-navy-700 px-3 py-2 text-sm text-white placeholder-navy-400 focus:border-teal-500 focus:outline-none">
                    <button type="submit" class="w-full bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">Subscribe</button>
                </form>
            </div>
        </div>
       <div class="mt-10 pt-6 border-t border-navy-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm text-navy-400">
    <p>&copy; {{ date('Y') }} Advance Resuscitation Academy. All rights reserved.</p>
    <p class="text-xs text-navy-500">
        Developed by
        <a href="https://wa.me/2349052850098" target="_blank" rel="noopener noreferrer"
           class="font-semibold text-teal-400 hover:text-teal-300 transition-colors">microX</a>
    </p>
</div>
    </div>
</footer>
@include('components.mobile-nav')
@include('components.whatsapp-button')
@stack('scripts')
<script>
(function () {
    const loader = document.getElementById('pageLoader');
    if (!loader) return;

    // Show loader on first paint (already visible). Hide once page is fully loaded.
    function hideLoader() {
        loader.style.opacity = '0';
        setTimeout(() => { loader.style.display = 'none'; }, 300);
    }
    if (document.readyState === 'complete') {
        hideLoader();
    } else {
        window.addEventListener('load', hideLoader);
    }

    // Show loader on any internal navigation (link click)
    document.addEventListener('click', function (e) {
        const link = e.target.closest('a');
        if (!link) return;
        const href = link.getAttribute('href');
        if (!href) return;
        if (href.startsWith('http') && !href.startsWith(window.location.origin)) return; // external
        if (href.startsWith('#')) return; // anchor
        if (link.target === '_blank') return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return; // new tab shortcuts
        if (link.hasAttribute('download')) return;

        e.preventDefault();
        loader.style.display = 'flex';
        loader.style.opacity = '1';
        setTimeout(() => { window.location.href = href; }, 150);
    });

    // Back/forward cache — hide loader when returning via history
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) hideLoader();
    });
})();
</script>
</body>
</html>