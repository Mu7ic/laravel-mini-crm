<?php

namespace App\Observers;

use App\Enums\DealEventType;
use App\Models\Deal;
use App\Models\Stage;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Keeps closed_at and lost_reason in step with the stage and writes the deal history.
 */
class DealObserver
{
    public function saving(Deal $deal): void
    {
        if (! $deal->isDirty('stage_id') && $deal->exists) {
            return;
        }

        $stage = Stage::query()->find($deal->stage_id);

        if ($stage === null || ! $stage->isClosed()) {
            $deal->closed_at = null;
            $deal->lost_reason = null;

            return;
        }

        $deal->closed_at ??= now();

        if ($stage->is_won) {
            $deal->lost_reason = null;
        }
    }

    public function created(Deal $deal): void
    {
        $this->record($deal, DealEventType::Created, ['stage' => $deal->stage?->name]);
    }

    public function updated(Deal $deal): void
    {
        if ($deal->wasChanged('stage_id')) {
            $this->recordStageChange($deal);
        }

        if ($deal->wasChanged('owner_id')) {
            $this->record($deal, DealEventType::OwnerChanged, [
                'from' => self::originalModel(User::class, $deal->getOriginal('owner_id'))?->name,
                'to' => $deal->owner()->first()?->name,
            ]);
        }

        if ($deal->wasChanged('amount')) {
            $this->record($deal, DealEventType::AmountChanged, ['from' => $deal->getOriginal('amount'), 'to' => $deal->amount]);
        }
    }

    private function recordStageChange(Deal $deal): void
    {
        $from = self::originalModel(Stage::class, $deal->getOriginal('stage_id'));
        $to = $deal->stage()->first();

        $type = match (true) {
            $to?->is_won === true => DealEventType::Won,
            $to?->is_lost === true => DealEventType::Lost,
            $from?->isClosed() === true => DealEventType::Reopened,
            default => DealEventType::StageChanged,
        };

        $this->record($deal, $type, [
            'from' => $from?->name,
            'to' => $to?->name,
            'reason' => $deal->lost_reason?->getLabel(),
        ]);
    }

    /**
     * The model an original foreign key pointed to.
     *
     * @template TModel of Model
     *
     * @param  class-string<TModel>  $class
     * @return TModel|null
     */
    private static function originalModel(string $class, mixed $key): ?Model
    {
        return is_int($key) || is_string($key) ? $class::query()->whereKey($key)->first() : null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function record(Deal $deal, DealEventType $type, array $data = []): void
    {
        $deal->events()->create([
            'user_id' => auth()->id(),
            'type' => $type,
            'data' => array_filter($data, fn (mixed $value): bool => $value !== null),
        ]);
    }
}
