<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_project(): void
    {
        $response = $this->post('/projects', [
            'name' => 'Work Project',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', [
            'name' => 'Work Project',
        ]);
    }

    public function test_can_create_task_with_auto_priority(): void
    {
        $project = Project::create(['name' => 'Home']);

        // First task
        $response1 = $this->post('/tasks', [
            'name' => 'Task One',
            'project_id' => $project->id,
        ]);
        $response1->assertRedirect();

        // Second task
        $response2 = $this->post('/tasks', [
            'name' => 'Task Two',
            'project_id' => null,
        ]);
        $response2->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'name' => 'Task One',
            'project_id' => $project->id,
            'priority' => 1,
        ]);

        $this->assertDatabaseHas('tasks', [
            'name' => 'Task Two',
            'project_id' => null,
            'priority' => 2,
        ]);
    }

    public function test_can_edit_task(): void
    {
        $project1 = Project::create(['name' => 'Home']);
        $project2 = Project::create(['name' => 'Work']);
        $task = Task::create([
            'name' => 'Original Task Name',
            'priority' => 1,
            'project_id' => $project1->id,
        ]);

        $response = $this->put("/tasks/{$task->id}", [
            'name' => 'Updated Task Name',
            'project_id' => $project2->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'name' => 'Updated Task Name',
            'project_id' => $project2->id,
        ]);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::create([
            'name' => 'To Delete',
            'priority' => 1,
        ]);

        $response = $this->delete("/tasks/{$task->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_can_reorder_tasks(): void
    {
        $task1 = Task::create(['name' => 'A', 'priority' => 1]);
        $task2 = Task::create(['name' => 'B', 'priority' => 2]);
        $task3 = Task::create(['name' => 'C', 'priority' => 3]);

        // Reorder to B, C, A
        $response = $this->postJson('/tasks/reorder', [
            'ids' => [$task2->id, $task3->id, $task1->id],
        ]);

        $response->assertOk();
        $response->assertJson(['status' => 'success']);

        $this->assertEquals(1, $task2->fresh()->priority);
        $this->assertEquals(2, $task3->fresh()->priority);
        $this->assertEquals(3, $task1->fresh()->priority);
    }

    public function test_can_filter_tasks_by_project(): void
    {
        $project1 = Project::create(['name' => 'Proj 1']);
        $project2 = Project::create(['name' => 'Proj 2']);

        $task1 = Task::create(['name' => 'Task P1', 'priority' => 1, 'project_id' => $project1->id]);
        $task2 = Task::create(['name' => 'Task P2', 'priority' => 2, 'project_id' => $project2->id]);

        $response = $this->get("/?project_id={$project1->id}");

        $response->assertOk();
        $response->assertSee('Task P1');
        $response->assertDontSee('Task P2');
    }
}
