<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LessonRequest;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;

class LessonController extends Controller
{
    public function index(Course $course, CourseModule $module)
    {
        $lessons = $module->lessons()->get();
        return view('admin.lessons.index', compact('course', 'module', 'lessons'));
    }

    public function create(Course $course, CourseModule $module)
    {
        return view('admin.lessons.create', compact('course', 'module'));
    }

    public function store(LessonRequest $request, Course $course, CourseModule $module)
    {
        $data = $request->validated();
        $data['course_module_id'] = $module->id;
        $data['sort_order'] = $data['sort_order'] ?? ($module->lessons()->max('sort_order') + 1);

        Lesson::create($data);

        return redirect()->route('admin.courses.modules.lessons.index', [$course, $module])->with('success', 'Lesson created.');
    }

public function edit(Course $course, CourseModule $module, Lesson $lesson)
{
    abort_unless($module->course_id === $course->id, 404);
    abort_unless($lesson->course_module_id === $module->id, 404);
    return view('admin.lessons.edit', compact('course', 'module', 'lesson'));
}

public function update(LessonRequest $request, Course $course, CourseModule $module, Lesson $lesson)
{
    abort_unless($module->course_id === $course->id, 404);
    abort_unless($lesson->course_module_id === $module->id, 404);
    $lesson->update($request->validated());
    return redirect()->route('admin.courses.modules.lessons.index', [$course, $module])->with('success', 'Lesson updated.');
}

public function destroy(Course $course, CourseModule $module, Lesson $lesson)
{
    abort_unless($module->course_id === $course->id, 404);
    abort_unless($lesson->course_module_id === $module->id, 404);
    $lesson->delete();
    return redirect()->route('admin.courses.modules.lessons.index', [$course, $module])->with('success', 'Lesson deleted.');
}

    public function reorder(Course $course, CourseModule $module)
    {
        $order = request('order', []);
        foreach ($order as $index => $id) {
            Lesson::where('course_module_id', $module->id)->where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['ok' => true]);
    }
}