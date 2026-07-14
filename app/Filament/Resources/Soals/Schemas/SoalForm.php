<?php

namespace App\Filament\Resources\Soals\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class SoalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tryout_id')
                    ->label('Tryout')
                    ->relationship('tryout', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('kategori')
                    ->options([
                    'TWK' => 'TWK',
                    'TIU' => 'TIU',
                    'TKP' => 'TKP',
                    ])
                    ->required(),
                Textarea::make('pertanyaan')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('opsi_a')
                    ->required(),
                TextInput::make('opsi_b')
                    ->required(),
                TextInput::make('opsi_c')
                    ->required(),
                TextInput::make('opsi_d')
                    ->required(),
                Select::make('jawaban_benar')
                    ->options([
                        'A' => 'A',
                        'B' => 'B',
                        'C' => 'C',
                        'D' => 'D',
                    ])
                    ->required(),
            ]);
    }
}
