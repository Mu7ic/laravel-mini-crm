<?php

namespace App\Filament\Resources\Deals\RelationManagers;

use App\Models\DealEvent;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * The deal history written by the observers; nothing here can be edited.
 */
class EventsRelationManager extends RelationManager
{
    protected static string $relationship = 'events';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('History');
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('user'))
            ->paginated([10, 25])
            ->columns([
                TextColumn::make('type')
                    ->label(__('Event'))
                    ->badge(),
                TextColumn::make('description')
                    ->label(__('Details'))
                    ->state(fn (DealEvent $record): string => $record->description())
                    ->wrap(),
                TextColumn::make('user.name')
                    ->label(__('Who'))
                    ->placeholder(__('System')),
                TextColumn::make('created_at')
                    ->label(__('When'))
                    ->dateTime('d.m.Y H:i'),
            ]);
    }
}
