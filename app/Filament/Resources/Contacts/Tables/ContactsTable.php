<?php

namespace App\Filament\Resources\Contacts\Tables;

use App\Models\Contact;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label(__('Full name'))
                    ->description(fn (Contact $record): ?string => $record->position)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('company.name')
                    ->label(__('Company'))
                    ->placeholder('—')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label(__('Email'))
                    ->placeholder('—')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('phone')
                    ->label(__('Phone'))
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('owner.name')
                    ->label(__('Owner'))
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('company')
                    ->label(__('Company'))
                    ->relationship('company', 'name')
                    ->searchable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
