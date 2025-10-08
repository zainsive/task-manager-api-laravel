<?php

namespace Tests\Unit\Models;

use App\Models\Tag;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TaskRelationshipTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_task_can_have_many_tags()
    {
        $task = Task::factory()->create();
        $tag = Tag::factory()->create(['user_id' => $task->project->user_id]);

        $task->tags()->attach($tag);

        $this->assertTrue($task->tags->contains($tag));
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $task->tags);
        $this->assertInstanceOf(Tag::class, $task->tags->first());
    }
}
