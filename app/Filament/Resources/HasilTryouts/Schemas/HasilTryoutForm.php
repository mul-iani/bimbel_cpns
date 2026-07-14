<?php

namespace App\Filament\Resources\HasilTryouts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HasilTryoutForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_peserta')
                    ->required(),
                TextInput::make('nilai_twk')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('nilai_tiu')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('nilai_tkp')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('total_nilai')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
