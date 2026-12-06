<?php

namespace App\Filament\Widgets;

use App\Enums\LostReason;
use App\Filament\Support\ResolvesCurrentUser;
use App\Models\Deal;
use Filament\Widgets\ChartWidget;

class LostReasonsChart extends ChartWidget
{
    use ResolvesCurrentUser;

    protected static ?int $sort = 3;

    protected ?string $maxHeight = '260px';

    public function getHeading(): string
    {
        return __('Why deals are lost');
    }

    public function getDescription(): string
    {
        return __('Lost deals over the last 90 days');
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    /**
     * @return array{labels: list<string>, datasets: list<array{data: list<int>, backgroundColor: list<string>}>}
     */
    public function getData(): array
    {
        $counts = Deal::query()
            ->visibleTo($this->currentUser())
            ->whereNotNull('lost_reason')
            ->where('closed_at', '>=', now()->subDays(90))
            ->get(['lost_reason'])
            ->countBy(fn (Deal $deal): string => $deal->lost_reason->value ?? '');

        $reasons = array_values(array_filter(LostReason::cases(), fn (LostReason $reason): bool => isset($counts[$reason->value])));

        return [
            'labels' => array_map(fn (LostReason $reason): string => $reason->getLabel(), $reasons),
            'datasets' => [[
                'data' => array_map(fn (LostReason $reason): int => (int) $counts[$reason->value], $reasons),
                'backgroundColor' => array_slice(['#8b5cf6', '#f59e0b', '#ef4444', '#06b6d4', '#64748b', '#22c55e'], 0, count($reasons)),
            ]],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
            'plugins' => ['legend' => ['position' => 'right']],
        ];
    }
}
