<?php

namespace App\Filament\Resources\Pakets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PaketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_paket')
                    ->label('Nama Paket')
                    ->required(),
                Select::make('jenis')
                    ->label('Jenis Paket')
                    ->options([
                        'bimbel' => 'Bimbel',
                        'tryout' => 'Tryout',
                    ])
                    ->required(),
                TextInput::make('harga')
                    ->label('Harga')
                    ->required()
                    ->numeric(),
                TextInput::make('masa_aktif')
                    ->label('Masa Aktif (Hari)')
                    ->required()
                    ->numeric(),
                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
            ]);
    }
}
