<?php

namespace Database\Factories;

use App\Models\Stage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stage>
 */
class StageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'sort' => fake()->numberBetween(1, 5),
            'probability' => 30,
            'color' => 'info',
        ];
    }

    public function won(): static
    {
        return $this->state(fn (array $attributes): array => ['sort' => 90, 'probability' => 100, 'color' => 'success', 'is_won' => true]);
    }

    public function lost(): static
    {
        return $this->state(fn (array $attributes): array => ['sort' => 91, 'probability' => 0, 'color' => 'danger', 'is_lost' => true]);
    }
}
