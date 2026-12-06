<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TaskResource;
use App\Filament\Support\KeepsOwnerForManagers;
use Filament\Resources\Pages\CreateRecord;

class CreateTask extends CreateRecord
{
    use KeepsOwnerForManagers;

    protected static string $resource = TaskResource::class;

    protected function ownerAttribute(): string
    {
        return 'assignee_id';
    }
}
