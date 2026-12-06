<?php

namespace App\Filament\Resources\Contacts\Schemas;

use App\Filament\Support\OwnerField;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label(__('Full name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('position')
                    ->label(__('Position'))
                    ->maxLength(255),
                Select::make('company_id')
                    ->label(__('Company'))
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload()
                    ->hiddenOn(RelationManager::class),
                TextInput::make('email')
                    ->label(__('Email'))
                    ->email()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label(__('Phone'))
                    ->tel()
                    ->maxLength(32),
                OwnerField::make()
                    ->hiddenOn(RelationManager::class),
            ]);
    }
}
