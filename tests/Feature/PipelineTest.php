<?php

namespace Tests\Feature;

use App\Enums\DealEventType;
use App\Enums\LostReason;
use App\Filament\Pages\Pipeline;
use App\Models\Deal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PipelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_dropping_a_card_moves_the_deal_and_keeps_the_column_order(): void
    {
        $stages = $this->pipeline();
        $manager = User::factory()->create();
        $first = Deal::factory()->for($stages['proposal'])->create(['owner_id' => $manager->id, 'position' => 0]);
        $moved = Deal::factory()->for($stages['new'])->create(['owner_id' => $manager->id, 'title' => 'Перетаскиваемая']);

        $this->actingAs($manager);

        Livewire::test(Pipeline::class)
            ->assertSee('Перетаскиваемая')
            ->call('moveDeal', $moved->id, $stages['proposal']->id, [$moved->id, $first->id]);

        $this->assertSame($stages['proposal']->id, $moved->refresh()->stage_id);
        $this->assertSame([$moved->id, $first->id], Deal::query()->where('stage_id', $stages['proposal']->id)->orderBy('position')->pluck('id')->all());
        $this->assertTrue($moved->events()->where('type', DealEventType::StageChanged)->exists());
    }

    public function test_dropping_into_the_lost_column_asks_for_a_reason(): void
    {
        $stages = $this->pipeline();
        $manager = User::factory()->create();
        $deal = Deal::factory()->for($stages['proposal'])->create(['owner_id' => $manager->id]);

        $this->actingAs($manager);

        Livewire::test(Pipeline::class)
            ->call('moveDeal', $deal->id, $stages['lost']->id, [$deal->id])
            ->assertActionMounted('lose')
            ->setActionData(['reason' => LostReason::NoBudget->value])
            ->callMountedAction();

        $deal->refresh();
        $this->assertSame($stages['lost']->id, $deal->stage_id);
        $this->assertSame(LostReason::NoBudget, $deal->lost_reason);
    }

    public function test_a_manager_cannot_move_someone_elses_deal(): void
    {
        $stages = $this->pipeline();
        $foreign = Deal::factory()->for($stages['new'])->create();

        $this->actingAs(User::factory()->create());

        Livewire::test(Pipeline::class)
            ->assertDontSee($foreign->title)
            ->call('moveDeal', $foreign->id, $stages['won']->id, [$foreign->id])
            ->assertNotFound();

        $this->assertSame($stages['new']->id, $foreign->refresh()->stage_id);
    }
}
