<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel
{
    /** Sees and manages everything: all deals, the pipeline stages and the team. */
    case Head = 'head';

    /** Works with their own deals and tasks; companies and contacts are shared. */
    case Manager = 'manager';

    public function getLabel(): string
    {
        return match ($this) {
            self::Head => __('Head of sales'),
            self::Manager => __('Sales manager'),
        };
    }
}
