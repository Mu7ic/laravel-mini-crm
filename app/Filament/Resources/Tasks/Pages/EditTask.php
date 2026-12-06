<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TaskResource;
use App\Filament\Support\KeepsOwnerForManagers;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTask extends EditRecord
{
    use KeepsOwnerForManagers;

    protected static string $resource = TaskResource::class;

    protected function ownerAttribute(): string
    {
        return 'assignee_id';
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
