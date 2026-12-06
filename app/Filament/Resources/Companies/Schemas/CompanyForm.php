<?php

namespace App\Filament\Resources\Companies\Schemas;

use App\Filament\Support\OwnerField;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Company'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Name'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('inn')
                            ->label(__('INN'))
                            ->helperText(__('10 digits for an organization, 12 for a sole trader.'))
                            ->rule('inn')
                            ->unique(ignoreRecord: true)
                            ->maxLength(12),
                        TextInput::make('industry')
                            ->label(__('Industry'))
                            ->maxLength(255),
                        TextInput::make('city')
                            ->label(__('City'))
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label(__('Phone'))
                            ->tel()
                            ->maxLength(32),
                        TextInput::make('email')
                            ->label(__('Email'))
                            ->email()
                            ->maxLength(255),
                        TextInput::make('website')
                            ->label(__('Website'))
                            ->url()
                            ->maxLength(255),
                        OwnerField::make(),
                    ]),
            ]);
    }
}
