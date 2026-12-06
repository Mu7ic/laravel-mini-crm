<?php

namespace App\Filament\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Server-side guard for the owner field: a manager cannot hand a record to someone else, even
 * with a crafted request, because the disabled field is replaced here.
 */
trait KeepsOwnerForManagers
{
    protected function ownerAttribute(): string
    {
        return 'owner_id';
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        if (! $user instanceof User || ! $user->isHead() || blank($data[$this->ownerAttribute()] ?? null)) {
            $data[$this->ownerAttribute()] = auth()->id();
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = auth()->user();

        if (! $user instanceof User || ! $user->isHead()) {
            $record = $this->getRecord();
            $data[$this->ownerAttribute()] = $record instanceof Model ? $record->getAttribute($this->ownerAttribute()) : auth()->id();
        }

        return $data;
    }
}
