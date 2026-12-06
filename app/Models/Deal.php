<?php

namespace App\Models;

use App\Enums\DealSource;
use App\Enums\LostReason;
use App\Observers\DealObserver;
use Database\Factories\DealFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $amount Whole rubles.
 * @property DealSource|null $source
 * @property LostReason|null $lost_reason
 * @property Carbon|null $expected_close_on
 * @property Carbon|null $closed_at
 */
#[Fillable(['title', 'company_id', 'contact_id', 'stage_id', 'owner_id', 'amount', 'source', 'expected_close_on', 'lost_reason', 'position'])]
#[ObservedBy(DealObserver::class)]
class Deal extends Model
{
    /** @use HasFactory<DealFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * @return BelongsTo<Contact, $this>
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * @return BelongsTo<Stage, $this>
     */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * @return HasMany<Task, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * @return HasMany<Note, $this>
     */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class)->latest();
    }

    /**
     * @return HasMany<DealEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(DealEvent::class)->latest('created_at')->latest('id');
    }

    public function isClosed(): bool
    {
        return $this->closed_at !== null;
    }

    public function markWon(): void
    {
        $this->moveTo(Stage::query()->where('is_won', true)->ordered()->firstOrFail());
    }

    public function markLost(LostReason $reason): void
    {
        $this->lost_reason = $reason;
        $this->moveTo(Stage::query()->where('is_lost', true)->ordered()->firstOrFail());
    }

    /**
     * Moves the deal to a stage and to the end of that stage's column on the board.
     */
    public function moveTo(Stage $stage, ?int $position = null): void
    {
        $this->stage()->associate($stage);
        $last = self::query()->where('stage_id', $stage->getKey())->max('position');
        $this->position = max(0, $position ?? (is_numeric($last) ? (int) $last + 1 : 0));
        $this->save();
    }

    /**
     * The head of sales sees every deal, a manager only their own.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isHead() ? $query : $query->where('owner_id', $user->getKey());
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNull('closed_at');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'source' => DealSource::class,
            'lost_reason' => LostReason::class,
            'expected_close_on' => 'date',
            'closed_at' => 'datetime',
            'position' => 'integer',
        ];
    }
}
