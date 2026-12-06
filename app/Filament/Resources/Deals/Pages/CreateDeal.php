<?php

namespace App\Filament\Resources\Deals\Pages;

use App\Filament\Resources\Deals\DealResource;
use App\Filament\Support\KeepsOwnerForManagers;
use Filament\Resources\Pages\CreateRecord;

class CreateDeal extends CreateRecord
{
    use KeepsOwnerForManagers;

    protected static string $resource = DealResource::class;
}
