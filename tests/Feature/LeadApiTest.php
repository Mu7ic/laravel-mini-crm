<?php

namespace Tests\Feature;

use App\Enums\DealSource;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['crm.lead_token' => 'secret-token']);
    }

    public function test_a_website_request_becomes_a_deal_for_the_least_busy_manager(): void
    {
        $stages = $this->pipeline();
        $busy = User::factory()->create();
        Deal::factory()->for($stages['new'])->create(['owner_id' => $busy->id]);
        $free = User::factory()->create();

        $response = $this->withToken('secret-token')->postJson('/api/leads', [
            'name' => 'Анна Морозова',
            'email' => 'anna@example.com',
            'company' => 'ООО «Север»',
            'message' => 'Нужен личный кабинет для дилеров',
            'page' => 'https://example.com/services',
        ]);

        $response->assertCreated();
        $deal = Deal::query()->findOrFail($response->json('deal_id'));

        $this->assertSame('Заявка с сайта: ООО «Север»', $deal->title);
        $this->assertSame(DealSource::Website, $deal->source);
        $this->assertSame($stages['new']->id, $deal->stage_id);
        $this->assertSame($free->id, $deal->owner_id);
        $this->assertSame('anna@example.com', $deal->contact?->email);
        $this->assertStringContainsString('Нужен личный кабинет для дилеров', (string) $deal->notes()->value('body'));
        $this->assertSame($free->id, $deal->tasks()->sole()->assignee_id);
    }

    public function test_a_returning_contact_is_not_duplicated(): void
    {
        $this->pipeline();
        User::factory()->create();
        Contact::factory()->create(['phone' => '+7 900 000-00-00']);

        $this->withToken('secret-token')
            ->postJson('/api/leads', ['name' => 'Повторно', 'phone' => '+7 900 000-00-00'])
            ->assertCreated();

        $this->assertSame(1, Contact::query()->count());
    }

    public function test_the_token_and_the_fields_are_checked(): void
    {
        $this->pipeline();

        $this->postJson('/api/leads', ['name' => 'Без токена', 'email' => 'a@example.com'])->assertUnauthorized();
        $this->withToken('wrong')->postJson('/api/leads', ['name' => 'Чужой', 'email' => 'a@example.com'])->assertUnauthorized();
        $this->withToken('secret-token')->postJson('/api/leads', ['name' => 'Без контактов'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'phone']);

        config(['crm.lead_token' => null]);
        $this->withToken('secret-token')->postJson('/api/leads', ['name' => 'Выключено', 'email' => 'a@example.com'])->assertNotFound();

        $this->assertSame(0, Deal::query()->count());
    }
}
