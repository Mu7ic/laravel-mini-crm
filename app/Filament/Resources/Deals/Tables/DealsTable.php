<?php

namespace App\Filament\Resources\Deals\Tables;

use App\Enums\DealSource;
use App\Models\Deal;
use App\Models\User;
use App\Support\Money;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DealsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['stage', 'company', 'owner']))
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label(__('Deal'))
                    ->description(fn (Deal $record): ?string => $record->company?->name)
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('stage.name')
                    ->label(__('Stage'))
                    ->badge()
                    ->color(fn (Deal $record): string => $record->stage->color ?? 'gray')
                    ->sortable(),
                TextColumn::make('amount')
                    ->label(__('Amount'))
                    ->formatStateUsing(fn (mixed $state): string => Money::format($state))
                    ->alignEnd()
                    ->sortable()
                    ->summarize(Sum::make()->label(__('Total'))->formatStateUsing(fn (mixed $state): string => Money::format($state))),
                TextColumn::make('expected_close_on')
                    ->label(__('Close by'))
                    ->date('d.m.Y')
                    ->placeholder('—')
                    ->color(fn (Deal $record): ?string => $record->closed_at === null && $record->expected_close_on?->isPast() ? 'danger' : null)
                    ->sortable(),
                TextColumn::make('owner.name')
                    ->label(__('Owner'))
                    ->placeholder('—')
                    ->visible(fn (): bool => auth()->user() instanceof User && auth()->user()->isHead()),
                TextColumn::make('source')
                    ->label(__('Source'))
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('Updated'))
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('open')
                    ->label(__('Status'))
                    ->placeholder(__('All deals'))
                    ->trueLabel(__('In progress'))
                    ->falseLabel(__('Closed'))
                    ->default(true)
                    ->queries(
                        true: fn (Builder $query) => $query->whereNull('closed_at'),
                        false: fn (Builder $query) => $query->whereNotNull('closed_at'),
                    ),
                SelectFilter::make('stage')
                    ->label(__('Stage'))
                    ->relationship('stage', 'name', fn (Builder $query) => $query->orderBy('sort'))
                    ->multiple(),
                SelectFilter::make('owner')
                    ->label(__('Owner'))
                    ->relationship('owner', 'name')
                    ->visible(fn (): bool => auth()->user() instanceof User && auth()->user()->isHead()),
                SelectFilter::make('source')
                    ->label(__('Source'))
                    ->options(DealSource::class),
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
