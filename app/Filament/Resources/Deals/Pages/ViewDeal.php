<?php

namespace App\Filament\Resources\Deals\Pages;

use App\Enums\LostReason;
use App\Filament\Resources\Deals\DealResource;
use App\Models\Deal;
use App\Models\Stage;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

/**
 * @property Deal $record
 */
class ViewDeal extends ViewRecord
{
    protected static string $resource = DealResource::class;

    public function getTitle(): string
    {
        return $this->record->title;
    }

    public function getSubheading(): ?string
    {
        return $this->record->company?->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('won')
                ->label(__('Won'))
                ->icon(Heroicon::OutlinedTrophy)
                ->color('success')
                ->visible(fn (): bool => ! $this->record->isClosed())
                ->authorize('update', $this->record)
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->record->markWon();
                    Notification::make()->title(__('The deal is won'))->success()->send();
                }),
            Action::make('lost')
                ->label(__('Lost'))
                ->icon(Heroicon::OutlinedXCircle)
                ->color('danger')
                ->visible(fn (): bool => ! $this->record->isClosed())
                ->authorize('update', $this->record)
                ->schema([
                    Select::make('reason')
                        ->label(__('Reason for losing'))
                        ->options(LostReason::class)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $reason = $data['reason'] ?? null;
                    $this->record->markLost($reason instanceof LostReason ? $reason : LostReason::from(is_string($reason) ? $reason : ''));
                    Notification::make()->title(__('The deal is closed as lost'))->send();
                }),
            Action::make('reopen')
                ->label(__('Reopen'))
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->visible(fn (): bool => $this->record->isClosed())
                ->authorize('update', $this->record)
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->record->moveTo(Stage::query()->open()->ordered()->firstOrFail());
                }),
            EditAction::make(),
        ];
    }
}
