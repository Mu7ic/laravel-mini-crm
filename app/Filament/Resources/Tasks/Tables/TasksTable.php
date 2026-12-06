<?php

namespace App\Filament\Resources\Tasks\Tables;

use App\Models\Task;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['deal', 'assignee', 'contact']))
            ->defaultSort('due_at')
            ->columns([
                IconColumn::make('type')
                    ->label('')
                    ->tooltip(fn (Task $record): string => $record->type->getLabel())
                    ->width('1%'),
                TextColumn::make('title')
                    ->label(__('Task'))
                    ->description(fn (Task $record): ?string => $record->deal->title ?? $record->contact?->name)
                    ->searchable()
                    ->wrap(),
                TextColumn::make('due_at')
                    ->label(__('Due'))
                    ->dateTime('d.m.Y H:i')
                    ->color(fn (Task $record): ?string => match (true) {
                        $record->completed_at !== null => 'gray',
                        $record->isOverdue() => 'danger',
                        $record->due_at->isToday() => 'warning',
                        default => null,
                    })
                    ->sortable(),
                TextColumn::make('assignee.name')
                    ->label(__('Assignee'))
                    ->placeholder('—')
                    ->visible(fn (): bool => auth()->user() instanceof User && auth()->user()->isHead()),
                TextColumn::make('completed_at')
                    ->label(__('Done'))
                    ->dateTime('d.m.Y H:i')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('complete')
                    ->label(__('Done'))
                    ->icon(Heroicon::OutlinedCheck)
                    ->color('success')
                    ->visible(fn (Task $record): bool => $record->completed_at === null)
                    ->authorize(fn (Task $record): bool => auth()->user()?->can('update', $record) ?? false)
                    ->action(fn (Task $record) => $record->update(['completed_at' => now()])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
