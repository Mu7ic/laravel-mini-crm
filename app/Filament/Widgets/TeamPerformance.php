<?php

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\Money;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * Per-manager numbers for the head of sales.
 */
class TeamPerformance extends TableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isHead();
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('Team'))
            ->query(fn () => User::query()
                ->where('role', UserRole::Manager)
                ->withSum(['deals as open_amount' => fn (Builder $deals): Builder => $deals->whereNull('closed_at')], 'amount')
                ->withSum(['deals as won_amount' => fn (Builder $deals): Builder => $deals
                    ->where('closed_at', '>=', now()->startOfMonth())
                    ->whereHas('stage', fn (Builder $stage): Builder => $stage->where('is_won', true))], 'amount')
                ->withCount(['tasks as overdue_tasks' => fn (Builder $tasks): Builder => $tasks->whereNull('completed_at')->where('due_at', '<', now())]))
            ->defaultSort('won_amount', 'desc')
            ->paginated(false)
            ->columns([
                TextColumn::make('name')->label(__('Manager')),
                TextColumn::make('open_amount')
                    ->label(__('In progress'))
                    ->formatStateUsing(fn (mixed $state): string => Money::format($state))
                    ->sortable(),
                TextColumn::make('won_amount')
                    ->label(__('Won this month'))
                    ->formatStateUsing(fn (mixed $state): string => Money::format($state))
                    ->sortable(),
                TextColumn::make('overdue_tasks')
                    ->label(__('Overdue tasks'))
                    ->color(fn (mixed $state): ?string => is_numeric($state) && $state > 0 ? 'danger' : null)
                    ->sortable(),
            ]);
    }
}
