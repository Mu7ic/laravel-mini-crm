<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DealEventType: string implements HasColor, HasLabel
{
    case Created = 'created';
    case StageChanged = 'stage_changed';
    case OwnerChanged = 'owner_changed';
    case AmountChanged = 'amount_changed';
    case Won = 'won';
    case Lost = 'lost';
    case Reopened = 'reopened';
    case NoteAdded = 'note_added';
    case TaskCompleted = 'task_completed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Created => __('Deal created'),
            self::StageChanged => __('Stage changed'),
            self::OwnerChanged => __('Owner changed'),
            self::AmountChanged => __('Amount changed'),
            self::Won => __('Deal won'),
            self::Lost => __('Deal lost'),
            self::Reopened => __('Deal reopened'),
            self::NoteAdded => __('Note added'),
            self::TaskCompleted => __('Task completed'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Won => 'success',
            self::Lost => 'danger',
            self::Created, self::Reopened => 'info',
            default => 'gray',
        };
    }
}
