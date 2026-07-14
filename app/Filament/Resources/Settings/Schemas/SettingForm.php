<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('nama_aplikasi')
                    ->label('Nama Aplikasi')
                    ->required(),

                TextInput::make('whatsapp_admin')
                    ->label('Nomor WhatsApp Admin')
                    ->helperText('Contoh: 628123456789')
                    ->required(),

                TextInput::make('email')
                    ->label('Email')
                    ->email(),

                FileUpload::make('logo')
                    ->label('Logo Aplikasi')
                    ->directory('logo')
                    ->image(),

                Textarea::make('alamat')
                    ->label('Alamat')
                    ->columnSpanFull(),
            ]);
    }
}
