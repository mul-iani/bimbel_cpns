<?php

namespace App\Filament\Resources\Soals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SoalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tryout.nama')
                    ->label('Tryout')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('kategori')
                    ->searchable(),
                TextColumn::make('opsi_a')
                    ->searchable(),
                TextColumn::make('opsi_b')
                    ->searchable(),
                TextColumn::make('opsi_c')
                    ->searchable(),
                TextColumn::make('opsi_d')
                    ->searchable(),
                TextColumn::make('jawaban_benar')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
