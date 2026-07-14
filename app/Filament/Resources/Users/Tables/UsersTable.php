<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

            TextColumn::make('kode_peserta')
                ->label('Kode Peserta')
                ->searchable()
                ->sortable(),

            TextColumn::make('name')
                ->label('Nama Peserta')
                ->searchable()
                ->sortable(),

            TextColumn::make('email')
                ->searchable(),

            TextColumn::make('telepon')
                ->label('No. HP')
                ->searchable(),

            TextColumn::make('role')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'admin' => 'danger',
                    'peserta' => 'success',
                    default => 'gray',
                }),

            TextColumn::make('created_at')
                ->label('Tanggal Daftar')
                ->date('d M Y')
                ->sortable(),
            ])

            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([

                Action::make('exportExcel')

                    ->label('Export Excel')

                    ->icon('heroicon-o-arrow-down-tray')

                    ->color('success')

                    ->action(function () {

                        return Excel::download(
                            new UsersExport(),
                            'data-peserta.xlsx'
                        );

                    }),

                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),

            ]);
    }
}
