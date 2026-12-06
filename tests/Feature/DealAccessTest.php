<?php

namespace Tests\Feature;

use App\Filament\Resources\Deals\DealResource;
use App\Filament\Resources\Deals\Pages\CreateDeal;
use App\Filament\Resources\Deals\Pages\EditDeal;
use App\Filament\Resources\Deals\Pages\ListDeals;
use App\Filament\Resources\Stages\StageResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Deal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DealAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_manager_sees_only_their_own_deals(): void
    {
        $stages = $this->pipeline();
        $manager = User::factory()->create();
        $own = Deal::factory()->for($stages['new'])->create(['owner_id' => $manager->id]);
        $foreign = Deal::factory()->for($stages['new'])->create();

        $this->actingAs($manager);

        Livewire::test(ListDeals::class)
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$foreign]);

        $this->get(DealResource::getUrl('view', ['record' => $foreign]))->assertNotFound();
        $this->get(DealResource::getUrl('view', ['record' => $own]))->assertOk();
    }

    public function test_the_head_of_sales_sees_every_deal(): void
    {
        $stages = $this->pipeline();
        $deals = Deal::factory()->count(2)->for($stages['new'])->create();

        $this->actingAs(User::factory()->head()->create());

        Livewire::test(ListDeals::class)->assertCanSeeTableRecords($deals);
    }

    public function test_a_manager_cannot_hand_a_deal_to_someone_else(): void
    {
        $stages = $this->pipeline();
        $manager = User::factory()->create();
        $colleague = User::factory()->create();
        $deal = Deal::factory()->for($stages['new'])->create(['owner_id' => $manager->id]);

        $this->actingAs($manager);

        Livewire::test(CreateDeal::class)
            ->fillForm(['title' => 'Новый сайт', 'stage_id' => $stages['new']->id, 'amount' => 100000, 'owner_id' => $colleague->id])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(EditDeal::class, ['record' => $deal->getRouteKey()])
            ->fillForm(['owner_id' => $colleague->id])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame([$manager->id], Deal::query()->distinct()->pluck('owner_id')->all());
    }

    public function test_only_the_head_of_sales_manages_stages_and_the_team(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(StageResource::getUrl())->assertForbidden();
        $this->get(UserResource::getUrl())->assertForbidden();

        $this->actingAs(User::factory()->head()->create());

        $this->get(StageResource::getUrl())->assertOk();
        $this->get(UserResource::getUrl())->assertOk();
    }
}
