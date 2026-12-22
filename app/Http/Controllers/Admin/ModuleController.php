<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModuleRequest;
use App\Models\Course;
use App\Models\CourseModule;

class ModuleController extends Controller
{
    public function index(Course $course)
    {
        $modules = $course->modules()->with('lessons')->get();
        return view('admin.modules.index', compact('course', 'modules'));
    }

    public function create(Course $course)
    {
        return view('admin.modules.create', compact('course'));
    }

    public function store(ModuleRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['course_id'] = $course->id;
        $data['sort_order'] = $data['sort_order'] ?? ($course->modules()->max('sort_order') + 1);

        CourseModule::create($data);

        return redirect()->route('admin.courses.modules.index', $course)->with('success', 'Module created.');
    }

public function edit(Course $course, CourseModule $module)
{
    abort_unless($module->course_id === $course->id, 404);
    return view('admin.modules.edit', compact('course', 'module'));
}

public function update(ModuleRequest $request, Course $course, CourseModule $module)
{
    abort_unless($module->course_id === $course->id, 404);
    $module->update($request->validated());
    return redirect()->route('admin.courses.modules.index', $course)->with('success', 'Module updated.');
}

public function destroy(Course $course, CourseModule $module)
{
    abort_unless($module->course_id === $course->id, 404);
    $module->delete();
    return redirect()->route('admin.courses.modules.index', $course)->with('success', 'Module deleted.');
}

    public function reorder(Course $course)
    {
        $order = request('order', []);
        foreach ($order as $index => $id) {
            CourseModule::where('course_id', $course->id)->where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['ok' => true]);
    }
}