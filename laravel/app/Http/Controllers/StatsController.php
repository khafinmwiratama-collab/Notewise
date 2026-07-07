<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Course;
use Carbon\Carbon;

class StatsController extends Controller
{
    public function index()
    {
        $total = Task::count();
        $done = Task::where('status','done')->count();

        $byCourse = Course::withCount(['tasks as completed_count' => function($q){ $q->where('status','done'); }])->withCount('tasks')->get();

        // trend: tasks completed per day last 14 days
        $from = Carbon::now()->subDays(13)->startOfDay();
        $trend = [];
        for ($i=0;$i<14;$i++) {
            $day = $from->copy()->addDays($i);
            $count = Task::whereDate('completed_at', $day->toDateString())->count();
            $trend[] = ['date'=>$day->format('Y-m-d'),'count'=>$count];
        }

        return view('notewise.stats.index', compact('total','done','byCourse','trend'));
    }
}
