<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListTasks extends ListRecords
{
    protected static string $resource = TaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'today' => Tab::make(__('Today and overdue'))
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('completed_at')->where('due_at', '<=', now()->endOfDay())),
            'upcoming' => Tab::make(__('Upcoming'))
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('completed_at')->where('due_at', '>', now()->endOfDay())),
            'done' => Tab::make(__('Done'))
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('completed_at')->reorder('completed_at', 'desc')),
        ];
    }
}
