<?php

namespace App\Filament\Resources\Deals\Schemas;

use App\Models\Deal;
use App\Support\Money;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DealInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('amount')
                            ->label(__('Amount'))
                            ->formatStateUsing(fn (mixed $state): string => Money::format($state))
                            ->size('lg')
                            ->weight('bold'),
                        TextEntry::make('stage.name')
                            ->label(__('Stage'))
                            ->badge()
                            ->color(fn (Deal $record): string => $record->stage->color ?? 'gray'),
                        TextEntry::make('owner.name')
                            ->label(__('Owner'))
                            ->placeholder('—'),
                        TextEntry::make('expected_close_on')
                            ->label(__('Expected close date'))
                            ->date('d.m.Y')
                            ->placeholder('—')
                            ->color(fn (Deal $record): ?string => $record->closed_at === null && $record->expected_close_on?->isPast() ? 'danger' : null),
                        TextEntry::make('company.name')
                            ->label(__('Company'))
                            ->placeholder('—'),
                        TextEntry::make('contact.name')
                            ->label(__('Contact person'))
                            ->placeholder('—')
                            ->helperText(fn (Deal $record): ?string => collect([$record->contact?->phone, $record->contact?->email])->filter()->implode(' · ') ?: null),
                        TextEntry::make('source')
                            ->label(__('Source'))
                            ->placeholder('—'),
                        TextEntry::make('lost_reason')
                            ->label(__('Reason for losing'))
                            ->visible(fn (Deal $record): bool => $record->lost_reason !== null),
                        TextEntry::make('closed_at')
                            ->label(__('Closed'))
                            ->date('d.m.Y')
                            ->visible(fn (Deal $record): bool => $record->closed_at !== null),
                    ]),
            ]);
    }
}
