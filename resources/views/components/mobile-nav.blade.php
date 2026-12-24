@php
    $isActive = fn($pattern) => request()->routeIs($pattern) ? 'text-teal-600' : 'text-navy-500';
@endphp

<nav class="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-navy-100 shadow-[0_-2px_10px_rgba(16,42,67,0.06)]">
    <div class="grid grid-cols-5">
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center py-2.5 gap-0.5 {{ $isActive('home') }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/></svg>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('courses.index') }}" class="flex flex-col items-center justify-center py-2.5 gap-0.5 {{ $isActive('courses.*') }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            <span class="text-[10px] font-medium">Courses</span>
        </a>
        <a href="{{ route('learning-paths.index') }}" class="flex flex-col items-center justify-center py-2.5 gap-0.5 {{ $isActive('learning-paths.*') }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            <span class="text-[10px] font-medium">Paths</span>
        </a>
        @auth
            <a href="{{ route('certificates.index') }}" class="flex flex-col items-center justify-center py-2.5 gap-0.5 {{ $isActive('certificates.*') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                <span class="text-[10px] font-medium">Certs</span>
            </a>
           <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : (auth()->user()->is_instructor ? route('instructor.dashboard') : route('student.dashboard')) }}" class="flex flex-col items-center justify-center py-2.5 gap-0.5 {{ $isActive('student.dashboard') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span class="text-[10px] font-medium">Account</span>
            </a>
        @else
            <a href="{{ route('about') }}" class="flex flex-col items-center justify-center py-2.5 gap-0.5 {{ $isActive('about') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-[10px] font-medium">About</span>
            </a>
            <a href="{{ route('login') }}" class="flex flex-col items-center justify-center py-2.5 gap-0.5 {{ $isActive('login') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                <span class="text-[10px] font-medium">Sign In</span>
            </a>
        @endauth
    </div>
    {{-- Safe area inset for iOS --}}
    <div style="height: env(safe-area-inset-bottom);" class="bg-white"></div>
</nav>