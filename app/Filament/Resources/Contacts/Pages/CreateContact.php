<?php

namespace App\Filament\Resources\Contacts\Pages;

use App\Filament\Resources\Contacts\ContactResource;
use App\Filament\Support\KeepsOwnerForManagers;
use Filament\Resources\Pages\CreateRecord;

class CreateContact extends CreateRecord
{
    use KeepsOwnerForManagers;

    protected static string $resource = ContactResource::class;
}
