<?php

namespace App\Filament\Widgets;

use App\Filament\Support\ResolvesCurrentUser;
use App\Models\Deal;
use Carbon\CarbonImmutable;
use Filament\Widgets\ChartWidget;

class WonByMonthChart extends ChartWidget
{
    use ResolvesCurrentUser;

    public const MONTHS = 6;

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '260px';

    public function getHeading(): string
    {
        return __('Won by month');
    }

    public function getDescription(): string
    {
        return __('Amount of won deals, thousands of rubles');
    }

    protected function getType(): string
    {
        return 'bar';
    }

    /**
     * Grouped in PHP rather than SQL so the query is the same on SQLite, MySQL and PostgreSQL.
     *
     * @return array{labels: list<string>, datasets: list<array{label: string, data: list<int>}>}
     */
    public function getData(): array
    {
        $start = CarbonImmutable::now()->startOfMonth()->subMonths(self::MONTHS - 1);

        $totals = Deal::query()
            ->visibleTo($this->currentUser())
            ->whereHas('stage', fn ($stage) => $stage->where('is_won', true))
            ->where('closed_at', '>=', $start)
            ->get(['amount', 'closed_at'])
            ->groupBy(fn (Deal $deal): string => $deal->closed_at?->format('Y-m') ?? '')
            ->map(fn ($deals): int => $deals->reduce(fn (int $total, Deal $deal): int => $total + $deal->amount, 0));

        $labels = [];
        $data = [];

        for ($month = 0; $month < self::MONTHS; $month++) {
            $date = $start->addMonths($month);
            $labels[] = $date->translatedFormat('M');
            $data[] = intdiv((int) ($totals[$date->format('Y-m')] ?? 0), 1000);
        }

        return [
            'labels' => $labels,
            'datasets' => [['label' => __('Won'), 'data' => $data]],
        ];
    }
}
