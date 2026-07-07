<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('month') ? Carbon::parse($request->query('month').'-01') : Carbon::now();
        $start = $date->copy()->startOfMonth()->startOfWeek();
        $end = $date->copy()->endOfMonth()->endOfWeek();

        $period = [];
        $current = $start->copy();
        while ($current->lte($end)) {
            $period[] = $current->copy();
            $current->addDay();
        }

        $tasks = Task::whereBetween('due_date', [$start->toDateString(), $end->toDateString()])->get()->groupBy(function($t){
            $dd = $t->due_date;
            if ($dd instanceof Carbon) return $dd->toDateString();
            try {
                return Carbon::parse($dd)->toDateString();
            } catch (\Exception $e) {
                return null;
            }
        });

        return view('notewise.calendar.index', compact('date','period','tasks'));
    }

    public function show($date)
    {
        $d = Carbon::parse($date);
        $tasks = Task::whereDate('due_date', $d->toDateString())->get();
        return view('notewise.calendar.show', compact('d','tasks'));
    }
}
