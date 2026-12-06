<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DealSource: string implements HasLabel
{
    case Website = 'website';
    case Referral = 'referral';
    case Call = 'call';
    case Email = 'email';
    case Event = 'event';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::Website => __('Website form'),
            self::Referral => __('Referral'),
            self::Call => __('Incoming call'),
            self::Email => __('Email'),
            self::Event => __('Event'),
            self::Other => __('Other'),
        };
    }
}
