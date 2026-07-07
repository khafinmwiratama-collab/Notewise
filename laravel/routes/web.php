<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\StatsController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('courses', CourseController::class);
Route::resource('tasks', TaskController::class)->except(['show']);
Route::post('/tasks/{task}/toggle', [TaskController::class, 'toggleComplete'])->name('tasks.toggle');

Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
Route::get('/calendar/{date}', [CalendarController::class, 'show'])->name('calendar.show');
Route::get('/stats', [StatsController::class, 'index'])->name('stats');

