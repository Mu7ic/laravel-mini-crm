<?php

namespace Database\Factories;

use App\Enums\TaskType;
use App\Models\Deal;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'deal_id' => Deal::factory(),
            'assignee_id' => User::factory(),
            'type' => fake()->randomElement(TaskType::cases()),
            'title' => fake()->sentence(4),
            'due_at' => fake()->dateTimeBetween('-2 days', '+5 days'),
        ];
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes): array => ['due_at' => now()->subDay(), 'completed_at' => null]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => ['completed_at' => now()]);
    }
}
