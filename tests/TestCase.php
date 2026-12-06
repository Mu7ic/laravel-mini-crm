<?php

namespace Tests;

use App\Models\Stage;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    /**
     * The usual pipeline: two open stages, a won one and a lost one.
     *
     * @return array{new: Stage, proposal: Stage, won: Stage, lost: Stage}
     */
    protected function pipeline(): array
    {
        return [
            'new' => Stage::factory()->create(['name' => 'Новый лид', 'sort' => 1]),
            'proposal' => Stage::factory()->create(['name' => 'Предложение', 'sort' => 2]),
            'won' => Stage::factory()->won()->create(['name' => 'Выиграна']),
            'lost' => Stage::factory()->lost()->create(['name' => 'Проиграна']),
        ];
    }
}
