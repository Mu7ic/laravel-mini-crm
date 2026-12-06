<?php

namespace App\Filament\Resources\Stages\Tables;

use App\Models\Stage;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('deals'))
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->columns([
                TextColumn::make('name')
                    ->label(__('Stage'))
                    ->badge()
                    ->color(fn (Stage $record): string => $record->color),
                TextColumn::make('probability')
                    ->label(__('Win probability'))
                    ->suffix('%'),
                IconColumn::make('is_won')
                    ->label(__('Won'))
                    ->boolean(),
                IconColumn::make('is_lost')
                    ->label(__('Lost'))
                    ->boolean(),
                TextColumn::make('deals_count')
                    ->label(__('Deals')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
