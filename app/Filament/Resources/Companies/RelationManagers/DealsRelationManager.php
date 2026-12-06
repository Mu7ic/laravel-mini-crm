<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Filament\Resources\Deals\DealResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class DealsRelationManager extends RelationManager
{
    protected static string $relationship = 'deals';

    protected static ?string $relatedResource = DealResource::class;

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Deals');
    }

    public function table(Table $table): Table
    {
        return $table;
    }
}
