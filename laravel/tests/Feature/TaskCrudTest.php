<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Course;
use App\Models\Task;

class TaskCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_task()
    {
        $course = Course::factory()->create(['name' => 'Test Course']);

        $response = $this->post(route('tasks.store'), [
            'course_id' => $course->id,
            'title' => 'Tugas Test',
            'description' => 'Deskripsi',
            'due_date' => now()->addDays(2)->toDateString(),
        ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', ['title' => 'Tugas Test']);
    }
}
