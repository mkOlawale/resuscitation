<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizQuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizQuestionController extends Controller
{
    public function index(Course $course, Quiz $quiz)
    {
        $questions = $quiz->questions()->with('options')->get();
        return view('admin.quizzes.questions.index', compact('course', 'quiz', 'questions'));
    }

    public function create(Course $course, Quiz $quiz)
    {
        return view('admin.quizzes.questions.create', compact('course', 'quiz'));
    }

    public function store(Request $request, Course $course, Quiz $quiz)
    {
        $validated = $this->validateQuestion($request);

        DB::transaction(function () use ($validated, $quiz) {
            $question = QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'type' => $validated['type'],
                'question' => $validated['question'],
                'explanation' => $validated['explanation'] ?? null,
                'marks' => $validated['marks'],
                'sort_order' => $validated['sort_order'] ?? ($quiz->questions()->max('sort_order') + 1),
            ]);

            if (in_array($validated['type'], ['multiple_choice', 'multiple_select', 'true_false'])) {
                foreach ($validated['options'] ?? [] as $i => $opt) {
                    if (!empty($opt['text'])) {
                        QuizQuestionOption::create([
                            'quiz_question_id' => $question->id,
                            'option_text' => $opt['text'],
                            'is_correct' => !empty($opt['is_correct']),
                            'sort_order' => $i,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.courses.quizzes.questions.index', [$course, $quiz])->with('success', 'Question added.');
    }

 public function edit(Course $course, Quiz $quiz, QuizQuestion $question)
{
    abort_unless($quiz->course_id === $course->id, 404);
    abort_unless($question->quiz_id === $quiz->id, 404);
    $question->load('options');
    return view('admin.quizzes.questions.edit', compact('course', 'quiz', 'question'));
}

  public function update(Request $request, Course $course, Quiz $quiz, QuizQuestion $question)
{
    abort_unless($quiz->course_id === $course->id, 404);
    abort_unless($question->quiz_id === $quiz->id, 404);
        $validated = $this->validateQuestion($request);

        DB::transaction(function () use ($validated, $question) {
            $question->update([
                'type' => $validated['type'],
                'question' => $validated['question'],
                'explanation' => $validated['explanation'] ?? null,
                'marks' => $validated['marks'],
                'sort_order' => $validated['sort_order'] ?? $question->sort_order,
            ]);

            if (in_array($validated['type'], ['multiple_choice', 'multiple_select', 'true_false'])) {
                $question->options()->delete();
                foreach ($validated['options'] ?? [] as $i => $opt) {
                    if (!empty($opt['text'])) {
                        QuizQuestionOption::create([
                            'quiz_question_id' => $question->id,
                            'option_text' => $opt['text'],
                            'is_correct' => !empty($opt['is_correct']),
                            'sort_order' => $i,
                        ]);
                    }
                }
            } else {
                $question->options()->delete();
            }
        });

        return redirect()->route('admin.courses.quizzes.questions.index', [$course, $quiz])->with('success', 'Question updated.');
    }

public function destroy(Course $course, Quiz $quiz, QuizQuestion $question)
{
    abort_unless($quiz->course_id === $course->id, 404);
    abort_unless($question->quiz_id === $quiz->id, 404);
    $question->delete();
    return redirect()->route('admin.courses.quizzes.questions.index', [$course, $quiz])->with('success', 'Question deleted.');
}

    private function validateQuestion(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:multiple_choice,multiple_select,true_false,short_answer'],
            'question' => ['required', 'string', 'max:5000'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'marks' => ['required', 'integer', 'min:1'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'options' => ['array'],
            'options.*.text' => ['nullable', 'string', 'max:500'],
            'options.*.is_correct' => ['nullable'],
        ]);
    }
}