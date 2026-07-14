<?php

namespace App\Filament\Resources\PaketPesertas\Schemas;

use App\Models\User;
use App\Models\Paket;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;

class PaketPesertaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('user_id')
                    ->label('Peserta')
                    ->options(
                        User::orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->required(),

                Select::make('paket_id')
                    ->label('Paket')
                    ->options(
                        Paket::orderBy('nama_paket')
                            ->pluck('nama_paket', 'id')
                    )
                    ->searchable()
                    ->required(),

                Select::make('status')
                    ->options([
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                    ])
                    ->default('aktif')
                    ->required(),

                DatePicker::make('tanggal_aktif')
                    ->required(),

                DatePicker::make('tanggal_berakhir')
                    ->required(),

            ]);
    }
}
