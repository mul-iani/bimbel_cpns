<?php

namespace App\Filament\Resources\PaketPesertas\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class PaketPesertasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('user.kode_peserta')
                    ->label('Kode Peserta')
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Nama Peserta')
                    ->searchable(),

                TextColumn::make('paket.nama_paket')
                    ->label('Paket')
                    ->searchable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'aktif' => 'success',
                        'nonaktif' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('tanggal_aktif')
                    ->label('Tanggal Aktif')
                    ->date('d M Y'),

                TextColumn::make('tanggal_berakhir')
                    ->label('Tanggal Berakhir')
                    ->date('d M Y'),

            ])
            ->filters([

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
