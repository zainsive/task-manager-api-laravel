<?php

namespace Tests\Unit\Models;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ProjectRelationshipTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_project_has_many_tasks()
    {
        // Create a project
        $project = Project::factory()->create();

        Task::factory()->create(['project_id' => $project->id]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $project->tasks);
        $this->assertInstanceOf(Task::class, $project->tasks->first());
    }
}
