<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('tasks')->get();
        return view('notewise.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('notewise.courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string',
            'semester' => 'nullable|string|max:50',
            'sks' => 'nullable|integer|min:0',
            'jenis' => 'nullable|string|max:50',
            'syarat' => 'nullable|string',
        ]);
        Course::create($data);
        return redirect()->route('courses.index')->with('success', 'Course created');
    }

    public function show(Course $course)
    {
        $course->load('tasks');
        return view('notewise.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('notewise.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string',
            'semester' => 'nullable|string|max:50',
            'sks' => 'nullable|integer|min:0',
            'jenis' => 'nullable|string|max:50',
            'syarat' => 'nullable|string',
        ]);
        $course->update($data);
        return redirect()->route('courses.index')->with('success', 'Course updated');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted');
    }
}
