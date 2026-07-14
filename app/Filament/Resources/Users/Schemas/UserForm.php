<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('kode_peserta')
                    ->label('Kode Peserta')
                    ->disabled(),

                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->required(),

                TextInput::make('telepon')
                    ->label('Nomor Telepon')
                    ->tel(),

                Textarea::make('alamat')
                    ->rows(3)
                    ->columnSpanFull(),

                \Filament\Forms\Components\Select::make('role')
                    ->options([
                        'admin' => 'Admin',
                        'peserta' => 'Peserta',
                    ])
                    ->required(),

                TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),

            ]);
    }
}
