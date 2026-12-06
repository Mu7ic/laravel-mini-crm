<?php

namespace App\Filament\Resources\Stages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class StageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label(__('Name'))
                    ->required()
                    ->maxLength(255),
                Select::make('color')
                    ->label(__('Colour'))
                    ->options([
                        'gray' => __('Gray'),
                        'info' => __('Blue'),
                        'primary' => __('Brand'),
                        'warning' => __('Amber'),
                        'success' => __('Green'),
                        'danger' => __('Red'),
                    ])
                    ->default('info')
                    ->required(),
                TextInput::make('probability')
                    ->label(__('Win probability'))
                    ->helperText(__('Used for the weighted pipeline forecast.'))
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(100)
                    ->suffix('%')
                    ->default(0)
                    ->required(),
                TextInput::make('sort')
                    ->label(__('Order'))
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                Toggle::make('is_won')
                    ->label(__('Deals here are won'))
                    ->live()
                    ->disabled(fn (Get $get): bool => (bool) $get('is_lost')),
                Toggle::make('is_lost')
                    ->label(__('Deals here are lost'))
                    ->live()
                    ->disabled(fn (Get $get): bool => (bool) $get('is_won')),
            ]);
    }
}
