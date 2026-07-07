<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $courses = [
            ['name' => 'Logika Informatika', 'code' => 'LOG101', 'semester' => 'Ganjil 2026', 'sks' => 3, 'jenis' => 'Teori', 'syarat' => ''],
            ['name' => 'Algoritma', 'code' => 'ALG201', 'semester' => 'Ganjil 2026', 'sks' => 3, 'jenis' => 'Teori', 'syarat' => 'Logika Informatika'],
        ];

        foreach ($courses as $c) {
            $course = Course::create(array_merge($c, ['user_id' => $user->id]));

            // create some tasks
            Task::create([
                'course_id' => $course->id,
                'title' => 'Tugas Pertama: Baca Bab 1',
                'description' => 'Baca materi dan ringkas.',
                'due_date' => now()->addDays(3)->toDateString(),
                'progress' => 0,
                'reminder_days_before' => 1,
            ]);

            Task::create([
                'course_id' => $course->id,
                'title' => 'Tugas Kedua: Soal Latihan',
                'description' => 'Kerjakan soal latihan.',
                'due_date' => now()->addDays(7)->toDateString(),
                'progress' => 0,
                'reminder_days_before' => 2,
            ]);
        }
    }
}
