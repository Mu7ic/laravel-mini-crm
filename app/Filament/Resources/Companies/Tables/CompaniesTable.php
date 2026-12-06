<?php

namespace App\Filament\Resources\Companies\Tables;

use App\Models\Company;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('deals'))
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->description(fn (Company $record): ?string => $record->city)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('inn')
                    ->label(__('INN'))
                    ->searchable()
                    ->placeholder('—'),
                TextColumn::make('industry')
                    ->label(__('Industry'))
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('phone')
                    ->label(__('Phone'))
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('deals_count')
                    ->label(__('Deals'))
                    ->sortable(),
                TextColumn::make('owner.name')
                    ->label(__('Owner'))
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('owner')
                    ->label(__('Owner'))
                    ->relationship('owner', 'name'),
                SelectFilter::make('industry')
                    ->label(__('Industry'))
                    ->options(fn (): array => Company::query()->whereNotNull('industry')->distinct()->orderBy('industry')->pluck('industry', 'industry')->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
