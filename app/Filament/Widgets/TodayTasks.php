<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Deals\DealResource;
use App\Models\Task;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * The signed-in user's own tasks for today and the overdue ones, whatever their role.
 */
class TodayTasks extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('My tasks for today'))
            ->query(fn () => Task::query()
                ->with('deal')
                ->where('assignee_id', auth()->id())
                ->pending()
                ->where('due_at', '<=', now()->endOfDay()))
            ->defaultSort('due_at')
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading(__('Nothing for today'))
            ->emptyStateIcon(Heroicon::OutlinedFaceSmile)
            ->columns([
                IconColumn::make('type')->label('')->width('1%'),
                TextColumn::make('title')
                    ->label(__('Task'))
                    ->description(fn (Task $record): ?string => $record->deal?->title)
                    ->url(fn (Task $record): ?string => $record->deal ? DealResource::getUrl('view', ['record' => $record->deal]) : null),
                TextColumn::make('due_at')
                    ->label(__('Due'))
                    ->dateTime('d.m H:i')
                    ->color(fn (Task $record): ?string => $record->isOverdue() ? 'danger' : null),
            ])
            ->recordActions([
                Action::make('complete')
                    ->label(__('Done'))
                    ->icon(Heroicon::OutlinedCheck)
                    ->color('success')
                    ->action(fn (Task $record) => $record->update(['completed_at' => now()])),
            ]);
    }
}
