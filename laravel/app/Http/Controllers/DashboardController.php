<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('tasks')->get();
        $upcoming = Task::where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        $total = Task::count();
        $done = Task::where('status', 'done')->count();

        return view('notewise.dashboard', compact('courses', 'upcoming', 'total', 'done'));
    }
}
