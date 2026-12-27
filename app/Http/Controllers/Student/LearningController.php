<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonBookmark;
use App\Models\LessonNote;
use App\Services\EnrollmentService;
use App\Services\ProgressService;
use Illuminate\Http\Request;

class LearningController extends Controller
{
    public function __construct(
        private EnrollmentService $enrollments,
        private ProgressService $progress
    ) {}

    public function start(Course $course)
    {
        $user = auth()->user();

        if (!$course->is_published) {
            abort(404);
        }

        if (!$this->enrollments->hasAccess($user, $course)) {
            if ($course->is_free) {
                $this->enrollments->enroll($user, $course);
            } else {
                return redirect()->route('courses.show', $course->slug)
                    ->with('error', 'Purchase this course to access the lessons.');
            }
        }

        $lastLesson = $this->progress->lastAccessedLesson($user, $course);
        $firstLesson = $lastLesson ?? $this->firstLesson($course);

        if (!$firstLesson) {
            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'This course has no published lessons yet.');
        }

        return redirect()->route('learn.lesson', [$course, $firstLesson]);
    }

  public function lesson(Course $course, Lesson $lesson)
{
    $user = auth()->user();

    if (!$course->is_published || !$lesson->is_published) {
        abort(404);
    }

    $lessonCourse = $lesson->module->course;
    if ($lessonCourse->id !== $course->id) {
        abort(404);
    }

    if (!$this->enrollments->hasAccess($user, $course) && !$lesson->is_free_preview) {
        return redirect()->route('courses.show', $course->slug)
            ->with('error', 'Purchase this course to access the lessons.');
    }

    $course->load([
        'modules' => fn($q) => $q->where('is_published', true)->orderBy('sort_order'),
        'modules.lessons' => fn($q) => $q->where('is_published', true)->orderBy('sort_order'),
    ]);

    $quizzes = $course->quizzes()
        ->where('is_published', true)
        ->orderByDesc('is_final_exam')
        ->orderBy('id')
        ->get();

    $progress = $this->progress->courseProgress($user, $course);
    $isBookmarked = LessonBookmark::where('user_id', $user->id)->where('lesson_id', $lesson->id)->exists();
    $lessonProgress = $user->lessonProgressFor($lesson->id);
    $notes = LessonNote::where('user_id', $user->id)->where('lesson_id', $lesson->id)->latest()->get();
    $hasAccess = $this->enrollments->hasAccess($user, $course) || $lesson->is_free_preview;

    $allLessons = $course->modules->flatMap(fn($m) => $m->lessons)->values();
    $currentIndex = $allLessons->search(fn($l) => $l->id === $lesson->id);
    $prevLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
    $nextLesson = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;

    \App\Models\LessonProgress::updateOrCreate(
        ['user_id' => $user->id, 'lesson_id' => $lesson->id],
        []
    );

    return view('student.learn', compact(
        'course', 'lesson', 'progress', 'isBookmarked', 'lessonProgress',
        'notes', 'prevLesson', 'nextLesson', 'hasAccess', 'quizzes'
    ));
}

public function courseOverview(Course $course)
{
    $user = auth()->user();

    if (!$course->is_published) {
        abort(404);
    }

    if (!$this->enrollments->hasAccess($user, $course)) {
        return redirect()->route('courses.show', $course->slug)
            ->with('error', 'Enrol in this course to access its content.');
    }

    $course->load([
        'modules' => fn($q) => $q->where('is_published', true)->orderBy('sort_order'),
        'modules.lessons' => fn($q) => $q->where('is_published', true)->orderBy('sort_order'),
    ]);

    $quizzes = $course->quizzes()
        ->where('is_published', true)
        ->orderByDesc('is_final_exam')
        ->orderBy('id')
        ->withCount('questions')
        ->get();

    $progress = $this->progress->courseProgress($user, $course);

    $lessonIds = $course->modules->flatMap(fn($m) => $m->lessons->pluck('id'));
    $completedIds = \App\Models\LessonProgress::where('user_id', $user->id)
        ->whereIn('lesson_id', $lessonIds)
        ->where('is_completed', true)
        ->pluck('lesson_id')
        ->toArray();

    $attemptsByQuiz = \App\Models\QuizAttempt::where('user_id', $user->id)
        ->whereIn('quiz_id', $quizzes->pluck('id'))
        ->get()
        ->groupBy('quiz_id');

    return view('student.course-overview', compact(
        'course', 'quizzes', 'progress', 'completedIds', 'attemptsByQuiz'
    ));
}

    public function completeLesson(Course $course, Lesson $lesson)
    {
        $user = auth()->user();

        if (!$this->enrollments->hasAccess($user, $course) && !$lesson->is_free_preview) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $this->progress->markLessonComplete($user, $lesson);
        $progress = $this->progress->courseProgress($user, $course);

        return response()->json([
            'ok' => true,
            'progress' => $progress,
        ]);
    }

    public function toggleBookmark(Course $course, Lesson $lesson)
    {
        $user = auth()->user();
        $existing = LessonBookmark::where('user_id', $user->id)->where('lesson_id', $lesson->id)->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['bookmarked' => false]);
        }

        LessonBookmark::create(['user_id' => $user->id, 'lesson_id' => $lesson->id]);
        return response()->json(['bookmarked' => true]);
    }

    public function saveNote(Request $request, Course $course, Lesson $lesson)
    {
        $validated = $request->validate(['content' => ['required', 'string', 'max:10000']]);

        $note = LessonNote::create([
            'user_id' => auth()->id(),
            'lesson_id' => $lesson->id,
            'content' => $validated['content'],
        ]);

        return response()->json(['ok' => true, 'note' => $note]);
    }

    public function deleteNote(Course $course, Lesson $lesson, LessonNote $note)
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }
        $note->delete();
        return response()->json(['ok' => true]);
    }

    private function firstLesson(Course $course): ?Lesson
    {
        return $course->modules()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->first()
            ?->lessons()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->first();
    }
}