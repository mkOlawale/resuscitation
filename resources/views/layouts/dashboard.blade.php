<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-navy-50 text-navy-900" x-data="{ sidebarOpen: false }">
<div class="min-h-screen flex">

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-30 lg:hidden"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-navy-900 text-white flex flex-col transition-transform duration-200">
        <div class="p-6 border-b border-navy-800 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-lg font-bold">ARA</a>
            <button @click="sidebarOpen = false" class="lg:hidden text-navy-300">✕</button>
        </div>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

            @if(auth()->user()->is_admin)

                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Dashboard</a>

                <p class="px-3 pt-3 pb-1 text-xs uppercase tracking-wide text-navy-500">Content</p>
                <a href="{{ route('admin.courses.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.courses.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Courses</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.categories.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Categories</a>

                <p class="px-3 pt-3 pb-1 text-xs uppercase tracking-wide text-navy-500">People</p>
                <a href="{{ route('admin.students.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.students.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Students</a>
                <a href="{{ route('admin.instructors.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.instructors.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Instructors</a>
                <a href="{{ route('admin.enrollments.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.enrollments.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Enrollments</a>

                <p class="px-3 pt-3 pb-1 text-xs uppercase tracking-wide text-navy-500">Commerce</p>
                <a href="{{ route('admin.payments.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.payments.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Payments</a>
                <a href="{{ route('admin.coupons.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.coupons.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Coupons</a>
                <a href="{{ route('admin.certificates.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.certificates.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Certificates</a>

                <p class="px-3 pt-3 pb-1 text-xs uppercase tracking-wide text-navy-500">Engagement</p>
                <a href="{{ route('admin.reviews.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.reviews.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Reviews</a>
                <a href="{{ route('admin.messages.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.messages.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Messages</a>
                <a href="{{ route('admin.notifications.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.notifications.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Notifications</a>

                <p class="px-3 pt-3 pb-1 text-xs uppercase tracking-wide text-navy-500">Analytics</p>
                <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.reports.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Reports</a>

            @elseif(auth()->user()->is_instructor)

                <a href="{{ route('instructor.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('instructor.dashboard') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Dashboard</a>
                <a href="{{ route('instructor.courses.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('instructor.courses.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">My Courses</a>

            @else

                <a href="{{ route('student.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('student.dashboard') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">My Learning</a>
                <a href="{{ route('courses.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">Browse Courses</a>
                <a href="{{ route('certificates.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('certificates.*') ? 'bg-navy-800 text-white' : 'text-navy-300 hover:bg-navy-800 hover:text-white' }}">My Certificates</a>
                <a href="{{ route('certificates.verify') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-navy-300 hover:bg-navy-800 hover:text-white">Verify Certificate</a>

            @endif

            <div class="pt-4 mt-4 border-t border-navy-800">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-navy-300 hover:bg-navy-800 hover:text-white" target="_blank">View Site ↗</a>
            </div>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-navy-100 h-16 flex items-center justify-between px-4 lg:px-6 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 text-navy-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg font-semibold text-navy-900">@yield('header', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-navy-600 hidden sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-navy-500 hover:text-red-600">Logout</button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-6 overflow-y-auto">
            @if(session('success'))
                <x-alert type="success" class="mb-4">{{ session('success') }}</x-alert>
            @endif
            @if(session('error'))
                <x-alert type="error" class="mb-4">{{ session('error') }}</x-alert>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>