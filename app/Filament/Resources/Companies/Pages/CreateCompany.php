<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Support\KeepsOwnerForManagers;
use Filament\Resources\Pages\CreateRecord;

class CreateCompany extends CreateRecord
{
    use KeepsOwnerForManagers;

    protected static string $resource = CompanyResource::class;
}
