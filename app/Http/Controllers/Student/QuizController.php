<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\EnrollmentService;
use App\Services\QuizService;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function __construct(
        private EnrollmentService $enrollments,
        private QuizService $quizzes
    ) {}

    public function show(Course $course, Quiz $quiz)
    {
        $user = auth()->user();

        if (!$this->enrollments->hasAccess($user, $course)) {
            return redirect()->route('courses.show', $course->slug)->with('error', 'Purchase this course to access assessments.');
        }
        if (!$quiz->is_published || $quiz->course_id !== $course->id) {
            abort(404);
        }

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $user->id)->latest()->get();
        $canAttempt = $this->quizzes->canAttempt($quiz, $user);
        $questionCount = $quiz->questions()->count();

        return view('student.quiz.show', compact('course', 'quiz', 'attempts', 'canAttempt', 'questionCount'));
    }

    public function start(Course $course, Quiz $quiz)
    {
        $user = auth()->user();

        if (!$this->enrollments->hasAccess($user, $course)) {
            return redirect()->route('courses.show', $course->slug)->with('error', 'Purchase this course to access assessments.');
        }

        $check = $this->quizzes->canAttempt($quiz, $user);
        if (!$check['allowed']) {
            return redirect()->route('quizzes.show', [$course, $quiz])->with('error', $check['reason']);
        }

        $attempt = $this->quizzes->startAttempt($quiz, $user);
        return redirect()->route('quizzes.take', [$course, $quiz, $attempt]);
    }

    public function take(Course $course, Quiz $quiz, QuizAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id() || $attempt->submitted_at) {
            abort(403);
        }

        $questions = $quiz->questions()->with('options')->get();
        if ($quiz->randomize_questions) {
            $questions = $questions->shuffle();
        }

        return view('student.quiz.take', compact('course', 'quiz', 'attempt', 'questions'));
    }

    public function submit(Request $request, Course $course, Quiz $quiz, QuizAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id() || $attempt->submitted_at) {
            abort(403);
        }

        $answers = $request->input('answers', []);
        $result = $this->quizzes->submitAttempt($attempt, $answers);

        return redirect()->route('quizzes.result', [$course, $quiz, $result]);
    }

    public function result(Course $course, Quiz $quiz, QuizAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$attempt->submitted_at) {
            return redirect()->route('quizzes.take', [$course, $quiz, $attempt]);
        }

        $attempt->load('answers.question.options');
        return view('student.quiz.result', compact('course', 'quiz', 'attempt'));
    }
}