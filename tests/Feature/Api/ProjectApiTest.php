<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProjectApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_store_a_new_project_without_authentication()
    {
        // Arrange
        $projectData = ['title' => 'My First Public Project'];

        // Act
        $response = $this->postJson('/api/projects', $projectData);

        // Assert
        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'My First Public Project']);

        $this->assertDatabaseHas('projects', ['title' => 'My First Public Project']);

        $this->assertDatabaseHas('users', ['email' => 'default@example.com']);
    }

    #[Test]
    public function it_rejects_storing_a_project_without_a_title()
    {
        // Arrange
        $projectData = ['title' => ''];

        // Act
        $response = $this->postJson('/api/projects', $projectData);

        // Assert
        $response->assertStatus(422);

        $response->assertJsonValidationErrorFor('title');
    }
}
