<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount([
                'deals as open_deals_count' => fn (Builder $deals): Builder => $deals->whereNull('closed_at'),
                'tasks as pending_tasks_count' => fn (Builder $tasks): Builder => $tasks->whereNull('completed_at'),
            ]))
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label(__('Full name'))
                    ->description(fn (User $record): string => $record->email)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->label(__('Role'))
                    ->badge(),
                TextColumn::make('open_deals_count')
                    ->label(__('Deals in progress')),
                TextColumn::make('pending_tasks_count')
                    ->label(__('Open tasks')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
