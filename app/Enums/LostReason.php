<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum LostReason: string implements HasLabel
{
    case Price = 'price';
    case Competitor = 'competitor';
    case NoBudget = 'no_budget';
    case NoResponse = 'no_response';
    case Postponed = 'postponed';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::Price => __('Too expensive'),
            self::Competitor => __('Chose a competitor'),
            self::NoBudget => __('No budget'),
            self::NoResponse => __('Stopped responding'),
            self::Postponed => __('Postponed'),
            self::Other => __('Other'),
        };
    }
}
