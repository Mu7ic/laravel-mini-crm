<?php

namespace Tests\Feature;

use App\Filament\Widgets\SalesOverview;
use App\Filament\Widgets\TeamPerformance;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_click_sign_in_works_only_in_demo_mode(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/demo-login/manager')->assertNotFound();
        $this->get('/login')->assertDontSee('Демо: вход в один клик');

        config(['crm.demo' => true]);

        $this->get('/login')->assertSee('Демо: вход в один клик');
        $this->post('/demo-login/manager')->assertRedirect();
        $this->assertAuthenticatedAs(User::query()->where('email', DatabaseSeeder::MANAGER_EMAIL)->sole());
    }

    public function test_the_team_is_read_only_on_the_demo(): void
    {
        $head = User::factory()->head()->create();
        $manager = User::factory()->create();

        $this->assertTrue($head->can('update', $manager));

        config(['crm.demo' => true]);

        $this->assertFalse($head->can('update', $manager));
        $this->assertFalse($head->can('create', User::class));
    }

    public function test_the_dashboard_shows_the_team_only_to_the_head_of_sales(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::query()->where('email', DatabaseSeeder::MANAGER_EMAIL)->sole());
        $this->assertFalse(TeamPerformance::canView());
        Livewire::test(SalesOverview::class)->assertSee('В работе')->assertSee('Конверсия');

        $this->actingAs(User::query()->where('email', DatabaseSeeder::HEAD_EMAIL)->sole());
        $this->assertTrue(TeamPerformance::canView());
        Livewire::test(TeamPerformance::class)->assertSee('Дмитрий Карпов');
    }
}
