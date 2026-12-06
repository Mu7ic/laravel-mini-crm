<?php

namespace App\Actions;

use App\Enums\DealSource;
use App\Enums\TaskType;
use App\Enums\UserRole;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Stage;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Turns a website form submission into a deal in the first stage, with a contact, the message as
 * a note and a task to call back within an hour.
 */
class CaptureLead
{
    /**
     * @param  array{name: string, email?: string|null, phone?: string|null, company?: string|null, message?: string|null, page?: string|null}  $lead
     */
    public function __invoke(array $lead): Deal
    {
        return DB::transaction(function () use ($lead): Deal {
            $owner = $this->nextManager();
            $company = filled($lead['company'] ?? null)
                ? Company::query()->firstOrCreate(['name' => $lead['company']], ['owner_id' => $owner?->getKey()])
                : null;
            $contact = $this->contact($lead, $company, $owner);

            $deal = Deal::query()->create([
                'title' => __('Website request: :name', ['name' => $company->name ?? $contact->name]),
                'company_id' => $company?->getKey(),
                'contact_id' => $contact->getKey(),
                'stage_id' => Stage::query()->open()->ordered()->valueOrFail('id'),
                'owner_id' => $owner?->getKey(),
                'source' => DealSource::Website,
                'amount' => 0,
            ]);

            $body = trim(($lead['message'] ?? '')."\n\n".(filled($lead['page'] ?? null) ? __('Sent from :page', ['page' => $lead['page']]) : ''));

            if ($body !== '') {
                $deal->notes()->create(['body' => $body]);
            }

            $deal->tasks()->create([
                'contact_id' => $contact->getKey(),
                'assignee_id' => $owner?->getKey(),
                'type' => TaskType::Call,
                'title' => __('Call back about the website request'),
                'due_at' => now()->addHour(),
            ]);

            return $deal;
        });
    }

    /**
     * The manager with the fewest open deals, so new requests are spread across the team.
     */
    private function nextManager(): ?User
    {
        return User::query()
            ->where('role', UserRole::Manager)
            ->withCount(['deals' => fn (Builder $deals): Builder => $deals->whereNull('closed_at')])
            ->orderBy('deals_count')
            ->orderBy('id')
            ->first()
            ?? User::query()->where('role', UserRole::Head)->orderBy('id')->first();
    }

    /**
     * @param  array{name: string, email?: string|null, phone?: string|null}  $lead
     */
    private function contact(array $lead, ?Company $company, ?User $owner): Contact
    {
        $email = $lead['email'] ?? null;
        $phone = $lead['phone'] ?? null;

        $existing = Contact::query()
            ->where(fn ($query) => $query
                ->when(filled($email), fn ($query) => $query->orWhere('email', $email))
                ->when(filled($phone), fn ($query) => $query->orWhere('phone', $phone)))
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        return Contact::query()->create([
            'name' => $lead['name'],
            'email' => $email,
            'phone' => $phone,
            'company_id' => $company?->getKey(),
            'owner_id' => $owner?->getKey(),
        ]);
    }
}
