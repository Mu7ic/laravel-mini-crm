<?php

namespace Tests\Feature;

use App\Filament\Resources\Companies\Pages\CreateCompany;
use App\Models\Company;
use App\Models\Deal;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CompanyTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_inn_is_checked_by_its_check_digit(): void
    {
        $manager = User::factory()->create();
        $this->actingAs($manager);

        Livewire::test(CreateCompany::class)
            ->fillForm(['name' => 'ООО «Ромашка»', 'inn' => '7707083894'])
            ->call('create')
            ->assertHasFormErrors(['inn']);

        Livewire::test(CreateCompany::class)
            ->fillForm(['name' => 'ООО «Ромашка»', 'inn' => '7707083893'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame($manager->id, Company::query()->sole()->owner_id);
    }

    public function test_a_manager_edits_only_their_own_companies(): void
    {
        $manager = User::factory()->create();

        $this->assertTrue($manager->can('update', Company::factory()->create(['owner_id' => $manager->id])));
        $this->assertFalse($manager->can('update', Company::factory()->create(['owner_id' => User::factory()->create()->id])));
        $this->assertFalse($manager->can('delete', Company::factory()->create(['owner_id' => $manager->id])));
    }

    public function test_the_demo_data_seeds_and_the_dashboard_opens(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::query()->where('email', DatabaseSeeder::HEAD_EMAIL)->sole());

        $this->get('/')->assertOk();
        $this->assertGreaterThan(30, Deal::query()->count());
    }
}
