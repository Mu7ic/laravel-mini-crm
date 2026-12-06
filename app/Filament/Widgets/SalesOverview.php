<?php

namespace App\Filament\Widgets;

use App\Filament\Support\ResolvesCurrentUser;
use App\Models\Deal;
use App\Support\Money;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * The four numbers a sales department looks at first. A manager sees their own, the head the team's.
 */
class SalesOverview extends StatsOverviewWidget
{
    use ResolvesCurrentUser;

    protected static ?int $sort = 1;

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $deals = fn () => Deal::query()->visibleTo($this->currentUser());

        $open = $deals()->open()->with('stage')->get(['id', 'amount', 'stage_id']);
        $forecast = $open->sum(fn (Deal $deal): int => intdiv($deal->amount * ($deal->stage->probability ?? 0), 100));

        $wonThisMonth = $deals()->whereHas('stage', fn ($stage) => $stage->where('is_won', true))
            ->where('closed_at', '>=', now()->startOfMonth());

        $closedRecently = $deals()->whereNotNull('closed_at')->where('closed_at', '>=', now()->subDays(90))->with('stage')->get(['id', 'stage_id']);
        $won = $closedRecently->filter(fn (Deal $deal): bool => $deal->stage->is_won ?? false)->count();
        $conversion = $closedRecently->isEmpty() ? null : (int) round($won * 100 / $closedRecently->count());

        return [
            Stat::make(__('In progress'), Money::format($open->sum('amount')))
                ->description(trans_choice(':count deal|:count deals', $open->count(), ['count' => $open->count()]))
                ->descriptionIcon(Heroicon::OutlinedBriefcase),
            Stat::make(__('Forecast'), Money::format($forecast))
                ->description(__('Amounts weighted by stage probability'))
                ->descriptionIcon(Heroicon::OutlinedChartBar),
            Stat::make(__('Won this month'), Money::format((clone $wonThisMonth)->sum('amount')))
                ->description(trans_choice(':count deal|:count deals', (clone $wonThisMonth)->count(), ['count' => (clone $wonThisMonth)->count()]))
                ->descriptionIcon(Heroicon::OutlinedTrophy)
                ->color('success'),
            Stat::make(__('Win rate'), $conversion === null ? '—' : $conversion.'%')
                ->description(__('Of deals closed in 90 days'))
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingUp),
        ];
    }
}
