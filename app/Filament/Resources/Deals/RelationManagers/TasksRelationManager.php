<?php

namespace App\Filament\Resources\Deals\RelationManagers;

use App\Filament\Resources\Tasks\TaskResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TasksRelationManager extends RelationManager
{
    protected static string $relationship = 'tasks';

    protected static ?string $relatedResource = TaskResource::class;

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Tasks');
    }

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(function (array $data): array {
                        $user = auth()->user();

                        if (! $user instanceof User || ! $user->isHead() || blank($data['assignee_id'] ?? null)) {
                            $data['assignee_id'] = auth()->id();
                        }

                        return $data;
                    }),
            ]);
    }
}
