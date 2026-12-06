<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Enums\TaskType;
use App\Filament\Support\OwnerField;
use App\Models\Deal;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                ToggleButtons::make('type')
                    ->label(__('Type'))
                    ->options(TaskType::class)
                    ->default(TaskType::Call)
                    ->inline()
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('title')
                    ->label(__('What to do'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                DateTimePicker::make('due_at')
                    ->label(__('Due'))
                    ->native(false)
                    ->seconds(false)
                    ->displayFormat('d.m.Y H:i')
                    ->default(fn () => now()->addDay()->setTime(10, 0))
                    ->required(),
                OwnerField::make('assignee_id', __('Assignee')),
                Select::make('deal_id')
                    ->label(__('Deal'))
                    ->options(function (): array {
                        $user = auth()->user();

                        return $user instanceof User
                            ? Deal::query()->visibleTo($user)->open()->orderBy('title')->pluck('title', 'id')->all()
                            : [];
                    })
                    ->searchable()
                    ->hiddenOn(RelationManager::class),
                Select::make('contact_id')
                    ->label(__('Contact person'))
                    ->relationship('contact', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
