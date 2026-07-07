<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Course;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query()->with('course');
        if ($request->filled('course')) $query->where('course_id', $request->course);
        if ($request->filled('status')) $query->where('status', $request->status);

        $tasks = $query->orderBy('due_date')->paginate(20)->appends($request->query());
        $courses = Course::all();
        return view('notewise.tasks.index', compact('tasks', 'courses'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('notewise.tasks.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'progress' => 'nullable|integer|min:0|max:100',
            'reminder_days_before' => 'nullable|integer|min:0',
        ]);

        $data['progress'] = $data['progress'] ?? 0;
        // auto-mark done if progress is 100
        if (isset($data['progress']) && intval($data['progress']) === 100) {
            $data['status'] = 'done';
            $data['completed_at'] = now();
        }

        $task = Task::create($data);
        return redirect()->route('tasks.index')->with('success', 'Task added');
    }

    public function edit(Task $task)
    {
        $courses = Course::all();
        return view('notewise.tasks.edit', compact('task', 'courses'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'progress' => 'nullable|integer|min:0|max:100',
            'status' => 'nullable|in:pending,in_progress,done',
            'reminder_days_before' => 'nullable|integer|min:0',
        ]);
        // normalize progress
        if (isset($data['progress'])) {
            $data['progress'] = intval($data['progress']);
        }

        // If progress is 100, make sure status is done and set completed_at
        if (isset($data['progress']) && $data['progress'] === 100) {
            $data['status'] = 'done';
            $data['completed_at'] = $task->completed_at ?? now();
        }

        // If status explicitly set to done and completed_at not set, set it
        if (isset($data['status']) && $data['status'] === 'done' && !$task->completed_at) {
            $data['completed_at'] = now();
        }

        // If status changed away from done, clear completed_at
        if (isset($data['status']) && $data['status'] !== 'done') {
            $data['completed_at'] = null;
        }

        $task->update($data);
        return redirect()->route('tasks.index')->with('success', 'Task updated');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted');
    }

    public function toggleComplete(Task $task)
    {
        if ($task->status === 'done') {
            $task->update(['status' => 'pending', 'completed_at' => null]);
        } else {
            $task->update(['status' => 'done', 'progress' => 100, 'completed_at' => now()]);
        }
        return back();
    }
}
