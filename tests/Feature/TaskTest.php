<?php

namespace Tests\Feature;

use App\Filament\Resources\Tasks\Pages\ListTasks;
use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Deal;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_manager_sees_their_tasks_and_completes_them(): void
    {
        $stages = $this->pipeline();
        $manager = User::factory()->create();
        $deal = Deal::factory()->for($stages['new'])->create(['owner_id' => $manager->id]);
        $own = Task::factory()->for($deal)->overdue()->create(['assignee_id' => $manager->id]);
        $foreign = Task::factory()->overdue()->create();

        $this->actingAs($manager);

        Livewire::test(ListTasks::class)
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$foreign])
            ->callTableAction('complete', $own);

        $this->assertNotNull($own->refresh()->completed_at);
    }

    public function test_the_menu_shows_the_number_of_overdue_tasks(): void
    {
        $manager = User::factory()->create();
        Task::factory()->count(2)->overdue()->create(['assignee_id' => $manager->id]);
        Task::factory()->overdue()->completed()->create(['assignee_id' => $manager->id]);
        Task::factory()->create(['assignee_id' => $manager->id, 'due_at' => now()->addDay()]);

        $this->actingAs($manager);

        $this->assertSame('2', TaskResource::getNavigationBadge());
    }
}
