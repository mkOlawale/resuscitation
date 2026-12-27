<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $lesson->title }} — {{ $course->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-navy-50 text-navy-900 min-h-screen" x-data="{ sidebarOpen: false }">

{{-- Top bar --}}
<header class="bg-white border-b border-navy-100 h-14 flex items-center justify-between px-4 sticky top-0 z-30">
    <div class="flex items-center gap-3">
        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-1.5 text-navy-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-navy-800 hover:text-teal-600 truncate max-w-xs">{{ $course->title }}</a>
    </div>
    <div class="flex items-center gap-4">
        <div class="hidden sm:flex items-center gap-2 text-sm text-navy-600">
            <div class="w-24 bg-navy-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-teal-500 h-full transition-all" style="width: {{ $progress['percentage'] }}%"></div>
            </div>
            <span class="font-semibold text-navy-800">{{ $progress['percentage'] }}%</span>
        </div>
        <a href="{{ route('dashboard') }}" class="text-sm text-navy-600 hover:text-teal-600">Exit</a>
    </div>
</header>

<div class="flex">
    {{-- Sidebar overlay on mobile --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-30 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:static inset-y-0 left-0 z-40 w-80 bg-white border-r border-navy-100 flex flex-col transition-transform duration-200 lg:h-[calc(100vh-3.5rem)] lg:sticky lg:top-14">
        <div class="p-4 border-b border-navy-100 flex items-center justify-between">
            <p class="font-semibold text-navy-900 text-sm">Course Content</p>
            <button @click="sidebarOpen = false" class="lg:hidden text-navy-400">✕</button>
            <a href="{{ route('learn.overview', $course) }}" class="text-xs text-teal-600 hover:underline mr-2">Overview</a>
        </div>
        <nav class="flex-1 overflow-y-auto p-2">
            @foreach($course->modules as $module)
                <div class="mb-2">
                    <p class="px-3 py-2 text-xs font-bold text-navy-500 uppercase tracking-wide">{{ $module->title }}</p>
                    <ul class="space-y-0.5">
                        @foreach($module->lessons as $l)
                            @php
                                $isCurrent = $l->id === $lesson->id;
                                $lProgress = auth()->user()->lessonProgressFor($l->id);
                                $isComplete = $lProgress?->is_completed ?? false;
                            @endphp
                            <li>
                                <a href="{{ route('learn.lesson', [$course, $l]) }}"
                                   class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-colors {{ $isCurrent ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-navy-700 hover:bg-navy-50' }}">
                                    @if($isComplete)
                                        <span class="text-teal-500 flex-shrink-0">✓</span>
                                    @else
                                        <span class="text-navy-300 flex-shrink-0">○</span>
                                    @endif
                                    <span class="flex-1 truncate">{{ $l->title }}</span>
                                    <span class="text-xs text-navy-400 flex-shrink-0">{{ $l->duration_minutes }}m</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            @if(isset($quizzes) && $quizzes->count())
    <div class="mb-2 mt-4 pt-4 border-t border-navy-100">
        <p class="px-3 py-2 text-xs font-bold text-navy-500 uppercase tracking-wide">Assessments</p>
        <ul class="space-y-0.5">
            @foreach($quizzes as $q)
                <li>
                    <a href="{{ route('quizzes.show', [$course, $q]) }}"
                       class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg text-navy-700 hover:bg-navy-50 transition-colors">
                        @if($q->is_final_exam)
                            <span class="text-amber-500 flex-shrink-0">🏆</span>
                        @else
                            <span class="text-teal-500 flex-shrink-0">📝</span>
                        @endif
                        <span class="flex-1 truncate">{{ $q->title }}</span>
                        @if($q->is_mandatory)
                            <span class="text-[10px] font-bold text-red-500">REQ</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
        </nav>
    </aside>

    {{-- Main content --}}
    <main class="flex-1 min-w-0 p-4 lg:p-8">
        @if(session('error'))
            <x-alert type="error" class="mb-4">{{ session('error') }}</x-alert>
        @endif

        {{-- Lesson header --}}
        <div class="flex items-start justify-between gap-4 mb-4">
            <div>
                <p class="text-xs text-navy-500 uppercase tracking-wide">{{ $lesson->module->title }}</p>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">{{ $lesson->title }}</h1>
                <div class="mt-1 flex items-center gap-3 text-xs text-navy-500">
                    <span>{{ ucfirst($lesson->type) }}</span>
                    <span>·</span>
                    <span>{{ $lesson->duration_minutes }} min</span>
                    @if(!$hasAccess)
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-medium">Preview only</span>
                    @endif
                </div>
            </div>
            <button id="bookmarkBtn" onclick="toggleBookmark()"
                    class="p-2 rounded-lg border border-navy-200 hover:bg-navy-50 transition-colors"
                    data-bookmarked="{{ $isBookmarked ? '1' : '0' }}">
                <span id="bookmarkIcon">{{ $isBookmarked ? '★' : '☆' }}</span>
            </button>
        </div>

        {{-- Content --}}
      @if($lesson->type === 'video' && $lesson->embed_url)
    <div class="bg-black rounded-xl overflow-hidden aspect-video mb-6">
        <iframe src="{{ $lesson->embed_url }}" class="w-full h-full" frameborder="0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
    </div>
    @elseif($lesson->type === 'video' && !$lesson->embed_url)
        <x-alert type="warning" class="mb-6">No video URL set for this lesson. Contact your instructor.</x-alert>
    @endif

        {{-- Mark complete --}}
        @if($hasAccess)
            <div class="bg-white rounded-xl border border-navy-100 p-4 mb-6 flex items-center justify-between">
                <div>
                    <p class="font-semibold text-navy-900 text-sm">
                        @if($lessonProgress?->is_completed)
                            ✓ Lesson completed
                        @else
                            Finished this lesson?
                        @endif
                    </p>
                    <p class="text-xs text-navy-500 mt-0.5">
                        {{ $progress['completed'] }} of {{ $progress['total'] }} lessons completed
                    </p>
                </div>
                <button onclick="markComplete()" id="completeBtn"
                        class="px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors {{ $lessonProgress?->is_completed ? 'bg-teal-100 text-teal-700 hover:bg-teal-200' : 'bg-teal-500 hover:bg-teal-600 text-white' }}">
                    {{ $lessonProgress?->is_completed ? 'Mark Incomplete' : 'Mark Complete' }}
                </button>
            </div>
        @else
            <x-alert type="warning" class="mb-6">
                This is a preview lesson. Purchase this course to unlock all lessons and progress tracking.
            </x-alert>
        @endif

        {{-- Notes --}}
        @if($hasAccess)
            <div class="bg-white rounded-xl border border-navy-100 p-6 mb-6">
                <h3 class="font-semibold text-navy-900 mb-3">My Notes</h3>
                <div id="notesList" class="space-y-2 mb-3">
                    @foreach($notes as $note)
                        <div class="bg-navy-50 rounded-lg p-3 text-sm text-navy-800 flex items-start justify-between gap-2" data-note-id="{{ $note->id }}">
                            <p class="flex-1 whitespace-pre-wrap">{{ $note->content }}</p>
                            <button onclick="deleteNote({{ $note->id }})" class="text-xs text-red-600 hover:underline flex-shrink-0">Delete</button>
                        </div>
                    @endforeach
                    @if($notes->isEmpty())
                        <p class="text-sm text-navy-500" id="noNotesMsg">No notes yet. Add one below.</p>
                    @endif
                </div>
                <div class="flex gap-2">
                    <textarea id="noteInput" rows="2" placeholder="Write a private note..." class="flex-1 rounded-lg border border-navy-200 px-3 py-2 text-sm"></textarea>
                    <button onclick="saveNote()" class="bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-4 rounded-lg">Save</button>
                </div>
            </div>
        @endif

        @if(!$nextLesson && isset($quizzes) && $quizzes->count())
            <x-card class="mt-6 bg-teal-50 border-teal-200">
                <p class="text-sm font-semibold text-navy-900">You've reached the end of the lessons.</p>
                <p class="text-xs text-navy-600 mt-1">Complete your assessments to finish the course.</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($quizzes as $q)
                        <a href="{{ route('quizzes.show', [$course, $q]) }}"
                        class="inline-flex items-center gap-1 bg-teal-500 hover:bg-teal-600 text-white text-xs font-semibold px-3 py-2 rounded-lg">
                            📝 {{ $q->title }}
                        </a>
                    @endforeach
                </div>
            </x-card>
        @endif

        {{-- Prev / Next --}}
        <div class="flex items-center justify-between gap-4">
            @if($prevLesson)
                <a href="{{ route('learn.lesson', [$course, $prevLesson]) }}" class="flex items-center gap-2 px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">
                    ← {{ Str::limit($prevLesson->title, 30) }}
                </a>
            @else
                <div></div>
            @endif

            @if($nextLesson)
                <a href="{{ route('learn.lesson', [$course, $nextLesson]) }}" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold">
                    Next: {{ Str::limit($nextLesson->title, 30) }} →
                </a>
            @else
                <span class="px-4 py-2.5 text-sm text-navy-500">End of course</span>
            @endif
        </div>
    </main>
</div>

<script>
const csrf = document.querySelector('meta[name="csrf-token"]').content;
const courseId = {{ $course->id }};
const lessonId = {{ $lesson->id }};
let isBookmarked = document.getElementById('bookmarkBtn').dataset.bookmarked === '1';
let isCompleted = {{ $lessonProgress?->is_completed ? 'true' : 'false' }};

async function toggleBookmark() {
    const res = await fetch(`/learn/${courseId}/lesson/${lessonId}/bookmark`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }
    });
    const data = await res.json();
    isBookmarked = data.bookmarked;
    document.getElementById('bookmarkIcon').textContent = isBookmarked ? '★' : '☆';
    document.getElementById('bookmarkBtn').dataset.bookmarked = isBookmarked ? '1' : '0';
}

async function markComplete() {
    const res = await fetch(`/learn/${courseId}/lesson/${lessonId}/complete`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }
    });
    const data = await res.json();
    if (data.ok) {
        isCompleted = !isCompleted;
        const btn = document.getElementById('completeBtn');
        if (isCompleted) {
            btn.textContent = 'Mark Incomplete';
            btn.className = 'px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors bg-teal-100 text-teal-700 hover:bg-teal-200';
        } else {
            btn.textContent = 'Mark Complete';
            btn.className = 'px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors bg-teal-500 hover:bg-teal-600 text-white';
        }
        location.reload();
    }
}

async function saveNote() {
    const content = document.getElementById('noteInput').value.trim();
    if (!content) return;
    const res = await fetch(`/learn/${courseId}/lesson/${lessonId}/notes`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ content })
    });
    if (res.ok) {
        const data = await res.json();
        const list = document.getElementById('notesList');
        const noMsg = document.getElementById('noNotesMsg');
        if (noMsg) noMsg.remove();
        const div = document.createElement('div');
        div.className = 'bg-navy-50 rounded-lg p-3 text-sm text-navy-800 flex items-start justify-between gap-2';
        div.dataset.noteId = data.note.id;
        div.innerHTML = `<p class="flex-1 whitespace-pre-wrap"></p><button onclick="deleteNote(${data.note.id})" class="text-xs text-red-600 hover:underline flex-shrink-0">Delete</button>`;
        div.querySelector('p').textContent = data.note.content;
        list.appendChild(div);
        document.getElementById('noteInput').value = '';
    }
}

async function deleteNote(noteId) {
    const res = await fetch(`/learn/${courseId}/lesson/${lessonId}/notes/${noteId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrf }
    });
    if (res.ok) {
        document.querySelector(`[data-note-id="${noteId}"]`)?.remove();
    }
}
</script>
</body>
</html>