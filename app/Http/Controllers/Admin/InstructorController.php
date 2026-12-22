<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class InstructorController extends Controller
{
    public function index()
    {
        $instructors = User::where('is_instructor', true)->withCount('coursesAsInstructor')->paginate(20);
        return view('admin.instructors.index', compact('instructors'));
    }

    public function create()
    {
        return view('admin.instructors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'designation' => ['nullable', 'string', 'max:150'],
            'institution' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_instructor'] = true;
        $validated['email_verified_at'] = now();

        User::create($validated);

        return redirect()->route('admin.instructors.index')->with('success', 'Instructor created.');
    }

    public function edit(User $instructor)
    {
        abort_unless($instructor->is_instructor, 404);
        return view('admin.instructors.edit', compact('instructor'));
    }

    public function update(Request $request, User $instructor)
    {
        abort_unless($instructor->is_instructor, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email,'.$instructor->id],
            'designation' => ['nullable', 'string', 'max:150'],
            'institution' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $instructor->update($validated);

        return redirect()->route('admin.instructors.index')->with('success', 'Instructor updated.');
    }

    public function destroy(User $instructor)
    {
        abort_unless($instructor->is_instructor, 404);

        $courseCount = Course::where('instructor_id', $instructor->id)->count();
        if ($courseCount > 0) {
            return back()->with('error', "Cannot delete: instructor has {$courseCount} course(s). Reassign them first.");
        }

        $instructor->delete();
        return redirect()->route('admin.instructors.index')->with('success', 'Instructor deleted.');
    }
}