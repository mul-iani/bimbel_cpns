<?php

namespace App\Filament\Resources\HasilTryouts;

use App\Filament\Resources\HasilTryouts\Pages\CreateHasilTryout;
use App\Filament\Resources\HasilTryouts\Pages\EditHasilTryout;
use App\Filament\Resources\HasilTryouts\Pages\ListHasilTryouts;
use App\Filament\Resources\HasilTryouts\Schemas\HasilTryoutForm;
use App\Filament\Resources\HasilTryouts\Tables\HasilTryoutsTable;
use App\Models\HasilTryout;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HasilTryoutResource extends Resource
{
    protected static ?string $model = HasilTryout::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_peserta';

    public static function form(Schema $schema): Schema
    {
        return HasilTryoutForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HasilTryoutsTable::configure($table);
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
            'index' => ListHasilTryouts::route('/'),
            'create' => CreateHasilTryout::route('/create'),
            'edit' => EditHasilTryout::route('/{record}/edit'),
        ];
    }
}
