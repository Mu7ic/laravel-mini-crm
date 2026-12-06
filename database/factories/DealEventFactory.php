<?php

namespace Database\Factories;

use App\Enums\DealEventType;
use App\Models\Deal;
use App\Models\DealEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DealEvent>
 */
class DealEventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'deal_id' => Deal::factory(),
            'type' => DealEventType::Created,
            'data' => [],
        ];
    }
}
