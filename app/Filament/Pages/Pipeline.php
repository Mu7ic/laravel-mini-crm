<?php

namespace App\Filament\Pages;

use App\Enums\LostReason;
use App\Filament\Resources\Deals\DealResource;
use App\Models\Deal;
use App\Models\Stage;
use App\Models\User;
use App\Support\Money;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Url;
use UnitEnum;

/**
 * The sales pipeline as a board: one column per stage, deals are dragged between them.
 */
class Pipeline extends Page
{
    /** Won and lost columns only show deals closed within this many days. */
    public const CLOSED_DAYS = 30;

    protected string $view = 'filament.pages.pipeline';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedViewColumns;

    protected static ?int $navigationSort = 1;

    #[Url]
    public ?int $ownerId = null;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Sales');
    }

    public static function getNavigationLabel(): string
    {
        return __('Pipeline');
    }

    public function getTitle(): string
    {
        return __('Pipeline');
    }

    /**
     * @return array<int, array{stage: Stage, deals: Collection<int, Deal>, total: string}>
     */
    public function getColumns(): array
    {
        $deals = $this->deals()->get()->groupBy('stage_id');

        return Stage::query()->ordered()->get()->map(function (Stage $stage) use ($deals): array {
            /** @var Collection<int, Deal> $stageDeals */
            $stageDeals = $deals->get($stage->id, new Collection);

            return [
                'stage' => $stage,
                'deals' => $stageDeals,
                'total' => Money::format($stageDeals->sum('amount')),
            ];
        })->all();
    }

    /**
     * @return array<int, string>
     */
    public function getOwnerOptions(): array
    {
        return $this->currentUser()->isHead()
            ? User::query()->orderBy('name')->get(['id', 'name'])
                ->mapWithKeys(fn (User $user): array => [$user->id => $user->name])
                ->all()
            : [];
    }

    public function getDealUrl(Deal $deal): string
    {
        return DealResource::getUrl('view', ['record' => $deal]);
    }

    /**
     * Called by the board after a card is dropped. $orderedIds is the new order of the target column.
     *
     * @param  array<int, int|string>  $orderedIds
     */
    public function moveDeal(int $dealId, int $stageId, array $orderedIds): void
    {
        $deal = $this->findDeal($dealId);
        $stage = Stage::query()->findOrFail($stageId);

        if ($stage->is_lost && $deal->stage_id !== $stage->getKey()) {
            $this->mountAction('lose', ['deal' => $deal->getKey()]);

            return;
        }

        $position = array_search((string) $deal->id, array_map('strval', $orderedIds), true);
        $deal->moveTo($stage, $position === false ? null : $position);

        foreach (array_values($orderedIds) as $index => $id) {
            Deal::query()->visibleTo($this->currentUser())
                ->whereKey($id)
                ->whereKeyNot($deal->getKey())
                ->where('stage_id', $stage->getKey())
                ->update(['position' => $index]);
        }
    }

    public function loseAction(): Action
    {
        return Action::make('lose')
            ->label(__('Lost'))
            ->modalHeading(__('Why was the deal lost?'))
            ->color('danger')
            ->schema([
                Select::make('reason')
                    ->label(__('Reason for losing'))
                    ->options(LostReason::class)
                    ->required(),
            ])
            ->action(function (array $data, array $arguments): void {
                $deal = $this->findDeal((int) (is_numeric($arguments['deal'] ?? null) ? $arguments['deal'] : 0));
                $reason = $data['reason'] ?? null;
                $deal->markLost($reason instanceof LostReason ? $reason : LostReason::from(is_string($reason) ? $reason : ''));

                Notification::make()->title(__('The deal is closed as lost'))->send();
            });
    }

    /**
     * @return Builder<Deal>
     */
    private function deals(): Builder
    {
        return Deal::query()
            ->visibleTo($this->currentUser())
            ->with(['company', 'owner'])
            ->when($this->ownerId !== null && $this->currentUser()->isHead(), fn (Builder $query) => $query->where('owner_id', $this->ownerId))
            ->where(fn (Builder $query) => $query->whereNull('closed_at')->orWhere('closed_at', '>=', now()->subDays(self::CLOSED_DAYS)))
            ->orderBy('position')
            ->orderByDesc('updated_at');
    }

    private function findDeal(int $id): Deal
    {
        $deal = Deal::query()->visibleTo($this->currentUser())->findOrFail($id);

        abort_unless($this->currentUser()->can('update', $deal), 403);

        return $deal;
    }

    private function currentUser(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
