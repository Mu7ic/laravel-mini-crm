<?php

namespace Tests\Feature;

use App\Enums\DealEventType;
use App\Enums\LostReason;
use App\Filament\Resources\Deals\Pages\CreateDeal;
use App\Filament\Resources\Deals\Pages\ViewDeal;
use App\Models\Deal;
use App\Models\DealEvent;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DealLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_stage_and_amount_changes_are_written_to_the_history(): void
    {
        $stages = $this->pipeline();
        $manager = User::factory()->create();
        $this->actingAs($manager);

        $deal = Deal::factory()->for($stages['new'])->create(['owner_id' => $manager->id, 'amount' => 100000]);
        $deal->moveTo($stages['proposal']);
        $deal->update(['amount' => 150000]);

        $this->assertSame(
            [DealEventType::Created, DealEventType::StageChanged, DealEventType::AmountChanged],
            $deal->events()->reorder('id')->pluck('type')->all(),
        );
        $this->assertSame('Новый лид → Предложение', $deal->events()->where('type', DealEventType::StageChanged)->sole()->description());
        $this->assertSame('100 000 ₽ → 150 000 ₽', $deal->events()->where('type', DealEventType::AmountChanged)->sole()->description());
        $this->assertSame($manager->id, $deal->events()->value('user_id'));
    }

    public function test_winning_closes_the_deal_and_reopening_clears_it(): void
    {
        $stages = $this->pipeline();
        $manager = User::factory()->create();
        $deal = Deal::factory()->for($stages['proposal'])->create(['owner_id' => $manager->id]);

        $this->actingAs($manager);

        Livewire::test(ViewDeal::class, ['record' => $deal->getRouteKey()])->callAction('won');

        $deal->refresh();
        $this->assertTrue($deal->stage->is_won);
        $this->assertNotNull($deal->closed_at);
        $this->assertTrue($deal->events()->where('type', DealEventType::Won)->exists());

        Livewire::test(ViewDeal::class, ['record' => $deal->getRouteKey()])->callAction('reopen');

        $deal->refresh();
        $this->assertNull($deal->closed_at);
        $this->assertTrue($deal->events()->where('type', DealEventType::Reopened)->exists());
    }

    public function test_a_lost_deal_needs_a_reason(): void
    {
        $stages = $this->pipeline();
        $manager = User::factory()->create();
        $deal = Deal::factory()->for($stages['proposal'])->create(['owner_id' => $manager->id]);

        $this->actingAs($manager);

        Livewire::test(ViewDeal::class, ['record' => $deal->getRouteKey()])
            ->callAction('lost', data: ['reason' => null])
            ->assertHasActionErrors(['reason' => 'required']);

        Livewire::test(ViewDeal::class, ['record' => $deal->getRouteKey()])
            ->callAction('lost', data: ['reason' => LostReason::Price->value]);

        $deal->refresh();
        $this->assertSame(LostReason::Price, $deal->lost_reason);
        $this->assertTrue($deal->stage->is_lost);
        $this->assertSame('Дорого', $deal->events()->where('type', DealEventType::Lost)->sole()->description());

        Livewire::test(CreateDeal::class)
            ->fillForm(['title' => 'Сразу проиграна', 'stage_id' => $stages['lost']->id, 'amount' => 1000])
            ->call('create')
            ->assertHasFormErrors(['lost_reason' => 'required']);
    }

    public function test_completed_tasks_and_new_notes_show_up_in_the_history(): void
    {
        $stages = $this->pipeline();
        $manager = User::factory()->create();
        $deal = Deal::factory()->for($stages['new'])->create(['owner_id' => $manager->id]);
        $task = Task::factory()->for($deal)->create(['assignee_id' => $manager->id, 'title' => 'Позвонить']);

        $this->actingAs($manager);
        $task->update(['completed_at' => now()]);
        $deal->notes()->create(['author_id' => $manager->id, 'body' => 'Клиент ждёт КП']);

        $this->assertSame(['Позвонить', 'Клиент ждёт КП'], $deal->events()
            ->whereIn('type', [DealEventType::TaskCompleted, DealEventType::NoteAdded])
            ->reorder('id')
            ->get()
            ->map(fn (DealEvent $event): string => $event->description())
            ->all());
    }
}
