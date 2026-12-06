<?php

namespace App\Filament\Support;

use App\Models\User;
use Filament\Forms\Components\Select;

/**
 * The responsible user. A new record belongs to whoever creates it; only the head of sales
 * can pick someone else.
 */
class OwnerField
{
    public static function make(string $name = 'owner_id', ?string $label = null): Select
    {
        return Select::make($name)
            ->label($label ?? __('Owner'))
            ->options(fn (): array => User::query()->orderBy('name')->pluck('name', 'id')->all())
            ->default(fn (): mixed => auth()->id())
            ->searchable()
            ->disabled(fn (): bool => ! self::currentUser()?->isHead())
            ->dehydrated();
    }

    private static function currentUser(): ?User
    {
        $user = auth()->user();

        return $user instanceof User ? $user : null;
    }
}
