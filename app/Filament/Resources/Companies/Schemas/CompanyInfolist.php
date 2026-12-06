<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompanyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('inn')->label(__('INN'))->placeholder('—')->copyable(),
                        TextEntry::make('industry')->label(__('Industry'))->placeholder('—'),
                        TextEntry::make('city')->label(__('City'))->placeholder('—'),
                        TextEntry::make('phone')->label(__('Phone'))->placeholder('—'),
                        TextEntry::make('email')->label(__('Email'))->placeholder('—')->copyable(),
                        TextEntry::make('website')->label(__('Website'))->placeholder('—')->url(fn (?string $state): ?string => $state, true),
                        TextEntry::make('owner.name')->label(__('Owner'))->placeholder('—'),
                        TextEntry::make('created_at')->label(__('Added'))->date('d.m.Y'),
                    ]),
            ]);
    }
}
