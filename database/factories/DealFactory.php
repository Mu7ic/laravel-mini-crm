<?php

namespace Database\Factories;

use App\Enums\DealSource;
use App\Models\Company;
use App\Models\Deal;
use App\Models\Stage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Deal>
 */
class DealFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'company_id' => Company::factory(),
            'stage_id' => Stage::factory(),
            'owner_id' => User::factory(),
            'amount' => fake()->numberBetween(20, 500) * 1000,
            'source' => fake()->randomElement(DealSource::cases()),
            'expected_close_on' => fake()->dateTimeBetween('now', '+2 months'),
        ];
    }
}
