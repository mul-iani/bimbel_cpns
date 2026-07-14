<?php

namespace App\Filament\Resources\PaketPesertas;

use App\Filament\Resources\PaketPesertas\Pages\CreatePaketPeserta;
use App\Filament\Resources\PaketPesertas\Pages\EditPaketPeserta;
use App\Filament\Resources\PaketPesertas\Pages\ListPaketPesertas;
use App\Filament\Resources\PaketPesertas\Schemas\PaketPesertaForm;
use App\Filament\Resources\PaketPesertas\Tables\PaketPesertasTable;
use App\Models\PaketPeserta;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaketPesertaResource extends Resource
{
    protected static ?string $model = PaketPeserta::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return PaketPesertaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaketPesertasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPaketPesertas::route('/'),
            'create' => CreatePaketPeserta::route('/create'),
            'edit' => EditPaketPeserta::route('/{record}/edit'),
        ];
    }
}
