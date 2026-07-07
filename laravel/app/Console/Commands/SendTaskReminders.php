<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use App\Models\Reminder;
use Carbon\Carbon;

class SendTaskReminders extends Command
{
    protected $signature = 'send:task-reminders';
    protected $description = 'Scan tasks and create/send reminders according to reminder_days_before';

    public function handle()
    {
        $today = Carbon::today();
        $tasks = Task::whereNotNull('due_date')->where('status','!=','done')->get();

        foreach ($tasks as $task) {
            if (!$task->reminder_days_before) continue;
            $sendAt = Carbon::parse($task->due_date)->subDays($task->reminder_days_before)->setTime(8,0);
            if ($sendAt->lte($today->copy()->endOfDay())) {
                // Create a reminder record if not exists
                Reminder::firstOrCreate([
                    'task_id' => $task->id,
                    'send_at' => $sendAt,
                ], ['user_id' => $task->course?->user_id]);
            }
        }

        // send unsent reminders with send_at <= now
        $ready = Reminder::where('sent', false)->where('send_at', '<=', Carbon::now())->get();
        foreach ($ready as $r) {
            $task = $r->task;
            if ($task && $task->course && $task->course->user && $task->course->user->email) {
                try {
                    \Mail::to($task->course->user->email)->send(new \App\Mail\TaskReminderMail($task));
                    $r->update(['sent' => true]);
                    $this->info('Sent reminder for task '.$r->task_id.' to '.$task->course->user->email);
                } catch (\Exception $e) {
                    $this->error('Failed sending reminder for task '.$r->task_id.': '.$e->getMessage());
                }
            } else {
                $r->update(['sent' => true]);
                $this->info('No recipient for task '.$r->task_id.', marked sent');
            }
        }

        return 0;
    }
}
