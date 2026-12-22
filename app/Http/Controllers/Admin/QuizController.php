<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuizRequest;
use App\Models\Course;
use App\Models\Quiz;

class QuizController extends Controller
{
    public function index(Course $course)
    {
        $quizzes = $course->quizzes()->withCount('questions', 'attempts')->latest()->get();
        return view('admin.quizzes.index', compact('course', 'quizzes'));
    }

    public function create(Course $course)
    {
        $modules = $course->modules()->get();
        return view('admin.quizzes.create', compact('course', 'modules'));
    }

    public function store(QuizRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['course_id'] = $course->id;

        Quiz::create($data);
        return redirect()->route('admin.courses.quizzes.index', $course)->with('success', 'Quiz created.');
    }

  public function edit(Course $course, Quiz $quiz)
{
    abort_unless($quiz->course_id === $course->id, 404);
    $modules = $course->modules()->get();
    return view('admin.quizzes.edit', compact('course', 'quiz', 'modules'));
}

public function update(QuizRequest $request, Course $course, Quiz $quiz)
{
    abort_unless($quiz->course_id === $course->id, 404);
    $quiz->update($request->validated());
    return redirect()->route('admin.courses.quizzes.index', $course)->with('success', 'Quiz updated.');
}

public function destroy(Course $course, Quiz $quiz)
{
    abort_unless($quiz->course_id === $course->id, 404);
    $quiz->delete();
    return redirect()->route('admin.courses.quizzes.index', $course)->with('success', 'Quiz deleted.');
}
}