<?php

namespace App\Models;

use App\Enums\DealEventType;
use App\Support\Money;
use Database\Factories\DealEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One line of a deal's history, written by the observers.
 *
 * @property DealEventType $type
 * @property array<string, mixed>|null $data
 * @property Carbon $created_at
 */
#[Fillable(['deal_id', 'user_id', 'type', 'data', 'created_at'])]
class DealEvent extends Model
{
    /** @use HasFactory<DealEventFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    /**
     * @return BelongsTo<Deal, $this>
     */
    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * A one-line description for the deal timeline.
     */
    public function description(): string
    {
        return match ($this->type) {
            DealEventType::StageChanged, DealEventType::OwnerChanged => $this->text('from', '—').' → '.$this->text('to', '—'),
            DealEventType::AmountChanged => Money::format($this->data['from'] ?? 0).' → '.Money::format($this->data['to'] ?? 0),
            DealEventType::Lost => $this->text('reason'),
            DealEventType::NoteAdded, DealEventType::TaskCompleted => $this->text('text'),
            default => '',
        };
    }

    private function text(string $key, string $missing = ''): string
    {
        $value = $this->data[$key] ?? null;

        return is_scalar($value) ? (string) $value : $missing;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => DealEventType::class,
            'data' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
