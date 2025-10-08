<?php

namespace Database\Factories;

use App\Models\User; // <-- Add this import
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->bs(),
        ];
    }
}
