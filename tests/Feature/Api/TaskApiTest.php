<?php

namespace Tests\Feature\Api;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\Tag;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function unauthenticated_users_cannot_fetch_tasks()
    {
        $this->getJson('/api/tasks')->assertUnauthorized();
    }

    #[Test]
    public function an_authenticated_user_can_fetch_only_their_tasks()
    {
        // Arrange: Create tasks for two different users
        $userOne = User::factory()->create();
        $taskForUserOne = Task::factory()->create(['project_id' => Project::factory()->create(['user_id' => $userOne->id])]);

        $userTwo = User::factory()->create();
        $taskForUserTwo = Task::factory()->create(['project_id' => Project::factory()->create(['user_id' => $userTwo->id])]);

        // Act & Assert
        $this->actingAs($userOne)
            ->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['title' => $taskForUserOne->title])
            ->assertJsonMissing(['title' => $taskForUserTwo->title]);
    }

    #[Test]
    public function tasks_are_sorted_by_upcoming_due_date()
    {
        // Arrange
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $taskDueToday = Task::factory()->create(['project_id' => $project->id, 'due_date' => today()]);
        $taskDueNextWeek = Task::factory()->create(['project_id' => $project->id, 'due_date' => today()->addWeek()]);
        $taskDueTomorrow = Task::factory()->create(['project_id' => $project->id, 'due_date' => today()->addDay()]);

        // Act & Assert
        $this->actingAs($user)
            ->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonPath('data.0.title', $taskDueToday->title)
            ->assertJsonPath('data.1.title', $taskDueTomorrow->title)
            ->assertJsonPath('data.2.title', $taskDueNextWeek->title);
    }

    #[Test]
    public function an_authenticated_user_cannot_create_a_task_with_invalid_data()
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->postJson('/api/tasks', [
                'title' => '',
                'project_id' => $project->id,
                'status' => 'todo',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrorFor('title');
    }

    #[Test]
    public function an_authenticated_user_can_create_a_task()
    {
        // Arrange
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);
        // Create tags that belong to the user
        $tags = Tag::factory()->count(2)->create(['user_id' => $user->id]);

        $taskData = [
            'title' => 'My new awesome task',
            'description' => 'A detailed description of the task.',
            'project_id' => $project->id,
            'tags' => $tags->pluck('id')->toArray(), // Pass an array of tag IDs
            'due_date' => '2025-12-31',
            'status' => 'in-progress',
        ];

        // Act
        $response = $this->actingAs($user)->postJson('/api/tasks', $taskData);

        // Assert
        $response->assertStatus(201); // 201 Created
        $response->assertJsonFragment(['title' => 'My new awesome task']);

        $this->assertDatabaseHas('tasks', [
            'title' => 'My new awesome task',
            'project_id' => $project->id,
        ]);

        $this->assertDatabaseHas('tag_task', [
            'task_id' => $response->json('data.id'),
            'tag_id' => $tags->first()->id,
        ]);
        $this->assertDatabaseHas('tag_task', [
            'task_id' => $response->json('data.id'),
            'tag_id' => $tags->last()->id,
        ]);
    }

    #[Test]
    public function a_user_cannot_update_another_users_task()
    {
        $userOne = User::factory()->create();
        $task = Task::factory()->create(['project_id' => Project::factory()->create(['user_id' => $userOne->id])]);

        $userTwo = User::factory()->create();

        $this->actingAs($userTwo)
            ->putJson("/api/tasks/{$task->id}", [
                'title' => 'A new title by user two',
            ])
            ->assertForbidden();
    }

    #[Test]
    public function an_authenticated_user_can_update_their_own_task()
    {
        // Arrange
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);
        $newProject = Project::factory()->create(['user_id' => $user->id]);
        $tags = Tag::factory()->count(2)->create(['user_id' => $user->id]);
        $newTags = Tag::factory()->count(2)->create(['user_id' => $user->id]);
        $task = Task::factory()->create(['project_id' => $project->id]);
        $task->tags()->attach($tags);

        $updateData = [
            'title' => 'Updated Task Title',
            'description' => 'Updated description.',
            'project_id' => $newProject->id,
            'tags' => $newTags->pluck('id')->toArray(),
            'due_date' => '2026-01-01',
            'status' => 'done',
        ];

        // Act
        $this->actingAs($user)
            ->putJson("/api/tasks/{$task->id}", $updateData)
            ->assertOk() // 200 OK
            ->assertJsonFragment(['title' => 'Updated Task Title']);

        // Assert
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task Title',
            'project_id' => $newProject->id,
            'status' => 'done',
        ]);

        $this->assertDatabaseHas('tag_task', ['task_id' => $task->id, 'tag_id' => $newTags->first()->id]);
        $this->assertDatabaseMissing('tag_task', ['task_id' => $task->id, 'tag_id' => $tags->first()->id]);
    }

    #[Test]
    public function a_user_cannot_delete_another_users_task()
    {
        // Arrange: Create a task for user one
        $userOne = User::factory()->create();
        $task = Task::factory()->create(['project_id' => Project::factory()->create(['user_id' => $userOne->id])]);

        $userTwo = User::factory()->create();

        // Act & Assert: User two tries to delete user one's task
        $this->actingAs($userTwo)
            ->deleteJson("/api/tasks/{$task->id}")
            ->assertForbidden();
    }

    #[Test]
    public function an_authenticated_user_can_delete_their_own_task()
    {
        // Arrange
        $user = User::factory()->create();
        $task = Task::factory()->create(['project_id' => Project::factory()->create(['user_id' => $user->id])]);
        $task->tags()->attach(Tag::factory()->create(['user_id' => $user->id]));

        // Act
        $this->actingAs($user)
            ->deleteJson("/api/tasks/{$task->id}")
            ->assertNoContent(); // 204

        // Assert
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
        $this->assertDatabaseMissing('tag_task', ['task_id' => $task->id]);
    }
}
