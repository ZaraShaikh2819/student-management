<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    // 1. Display all teachers
    public function index()
    {
        $teacher = Teacher::latest()->get();

        return view('teacher.index', compact('teacher'));
    }

    // 2. Display registration form
    public function create()
    {
        return view('teacher.create');
    }

    // 3. Store a new teacher
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'required|digits:10',
            'date_of_birth' => 'nullable|date|before:today',
            'course' => 'required|string|max:255',
            'experience' => 'required|integer|between:0,50',
        ]);

        Teacher::create($data);

        return redirect()
            ->route('teacher.index')
            ->with('success', 'Teacher added successfully!');
    }

    // 4. Display individual teacher
    public function show(Teacher $teacher)
    {
        return view('teacher.show', compact('teacher'));
    }

    // 5. Display edit form
    public function edit(Teacher $teacher)
    {
        return view('teacher.edit', compact('teacher'));
    }

    // 6. Update existing teacher
    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('teachers', 'email')->ignore($teacher->id),
            ],
            'phone' => 'required|digits:10',
            'date_of_birth' => 'nullable|date|before:today',
            'course' => 'required|string|max:255',
            'experience' => 'required|integer|between:0,50',
        ]);

        $teacher->update($data);

        return redirect()
            ->route('teacher.index')
            ->with('success', 'Teacher updated successfully!');
    }

    // 7. Delete teacher
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()
            ->route('teacher.index')
            ->with('success', 'Teacher deleted successfully!');
    }
}
 