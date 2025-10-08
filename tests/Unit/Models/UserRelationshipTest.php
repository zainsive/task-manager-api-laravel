<?php

namespace Tests\Unit\Models;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class UserRelationshipTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_user_has_many_projects()
    {
        // Create a user
        $user = User::factory()->create();

        Project::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $user->projects);
        $this->assertInstanceOf(Project::class, $user->projects->first());
    }

    #[Test]
    public function a_user_has_many_tags()
    {
        $user = User::factory()->create();

        Tag::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $user->tags);
        $this->assertInstanceOf(Tag::class, $user->tags->first());
    }
}
