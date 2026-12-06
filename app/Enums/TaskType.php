<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum TaskType: string implements HasIcon, HasLabel
{
    case Call = 'call';
    case Meeting = 'meeting';
    case Email = 'email';
    case Todo = 'todo';

    public function getLabel(): string
    {
        return match ($this) {
            self::Call => __('Call'),
            self::Meeting => __('Meeting'),
            self::Email => __('Email'),
            self::Todo => __('Task'),
        };
    }

    public function getIcon(): Heroicon
    {
        return match ($this) {
            self::Call => Heroicon::OutlinedPhone,
            self::Meeting => Heroicon::OutlinedUserGroup,
            self::Email => Heroicon::OutlinedEnvelope,
            self::Todo => Heroicon::OutlinedCheckCircle,
        };
    }
}
