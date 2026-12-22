<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $quiz->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-navy-50 font-sans antialiased text-navy-900 min-h-screen">
<header class="bg-white border-b border-navy-100 h-14 flex items-center justify-between px-4 sticky top-0 z-30">
    <div>
        <p class="text-xs text-navy-500">{{ $course->title }}</p>
        <h1 class="text-sm font-bold text-navy-900">{{ $quiz->title }} — Attempt {{ $attempt->attempt_number }}</h1>
    </div>
    <div class="flex items-center gap-4">
        @if($quiz->time_limit_minutes)
            <div class="text-sm font-semibold text-navy-900">
                Time: <span id="timer" data-minutes="{{ $quiz->time_limit_minutes }}">--:--</span>
            </div>
        @endif
    </div>
</header>

<form method="POST" action="{{ route('quizzes.submit', [$course, $quiz, $attempt]) }}" id="quizForm" class="max-w-3xl mx-auto p-4 lg:p-8 space-y-4">
    @csrf

    @foreach($questions as $i => $question)
        <x-card>
            <div class="flex items-start justify-between mb-3">
                <p class="text-xs font-semibold text-teal-600">Question {{ $i + 1 }} of {{ $questions->count() }}</p>
                <span class="text-xs text-navy-500">{{ $question->marks }} {{ Str::plural('mark', $question->marks) }}</span>
            </div>
            <p class="font-medium text-navy-900 mb-4">{{ $question->question }}</p>

            @if($question->type === 'multiple_choice' || $question->type === 'true_false')
                <div class="space-y-2">
                    @foreach($question->options as $opt)
                        <label class="flex items-center gap-3 p-3 rounded-lg border border-navy-200 hover:bg-navy-50 cursor-pointer">
                            <input type="radio" name="answers[{{ $question->id }}][]" value="{{ $opt->id }}" class="text-teal-500">
                            <span class="text-sm text-navy-800">{{ $opt->option_text }}</span>
                        </label>
                    @endforeach
                </div>

            @elseif($question->type === 'multiple_select')
                <div class="space-y-2">
                    @foreach($question->options as $opt)
                        <label class="flex items-center gap-3 p-3 rounded-lg border border-navy-200 hover:bg-navy-50 cursor-pointer">
                            <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $opt->id }}" class="rounded text-teal-500">
                            <span class="text-sm text-navy-800">{{ $opt->option_text }}</span>
                        </label>
                    @endforeach
                </div>

            @elseif($question->type === 'short_answer')
                <textarea name="answers[{{ $question->id }}]" rows="3" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm" placeholder="Type your answer..."></textarea>
            @endif
        </x-card>
    @endforeach

    <div class="flex justify-end">
        <x-button type="submit" variant="primary">Submit Quiz</x-button>
    </div>
</form>

<script>
@if($quiz->time_limit_minutes)
const timerEl = document.getElementById('timer');
let secondsLeft = {{ $quiz->time_limit_minutes * 60 }};
function tick() {
    if (secondsLeft <= 0) {
        document.getElementById('quizForm').submit();
        return;
    }
    const m = Math.floor(secondsLeft / 60);
    const s = secondsLeft % 60;
    timerEl.textContent = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
    secondsLeft--;
}
tick();
setInterval(tick, 1000);
@endif
</script>
</body>
</html>