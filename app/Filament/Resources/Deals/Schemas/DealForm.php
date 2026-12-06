<?php

namespace App\Filament\Resources\Deals\Schemas;

use App\Enums\DealSource;
use App\Enums\LostReason;
use App\Filament\Support\OwnerField;
use App\Models\Contact;
use App\Models\Stage;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DealForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Deal'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Title'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Select::make('company_id')
                            ->label(__('Company'))
                            ->relationship('company', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('contact_id', null))
                            ->hiddenOn(RelationManager::class),
                        Select::make('contact_id')
                            ->label(__('Contact person'))
                            ->options(fn (Get $get): array => Contact::query()
                                ->when($get('company_id'), fn ($query, $companyId) => $query->where('company_id', $companyId))
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->all())
                            ->searchable(),
                        TextInput::make('amount')
                            ->label(__('Amount'))
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(1_000_000_000)
                            ->suffix('₽')
                            ->default(0)
                            ->required(),
                        DatePicker::make('expected_close_on')
                            ->label(__('Expected close date'))
                            ->native(false)
                            ->displayFormat('d.m.Y'),
                        Select::make('stage_id')
                            ->label(__('Stage'))
                            ->options(fn (): array => Stage::query()->ordered()->pluck('name', 'id')->all())
                            ->default(fn (): mixed => Stage::query()->open()->ordered()->value('id'))
                            ->required()
                            ->live(),
                        Select::make('lost_reason')
                            ->label(__('Reason for losing'))
                            ->options(LostReason::class)
                            ->visible(fn (Get $get): bool => self::isLostStage($get('stage_id')))
                            ->required(fn (Get $get): bool => self::isLostStage($get('stage_id'))),
                        Select::make('source')
                            ->label(__('Source'))
                            ->options(DealSource::class),
                        OwnerField::make(),
                    ]),
            ]);
    }

    public static function isLostStage(mixed $stageId): bool
    {
        return filled($stageId) && Stage::query()->whereKey($stageId)->where('is_lost', true)->exists();
    }
}
