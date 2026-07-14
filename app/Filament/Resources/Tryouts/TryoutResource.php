<?php

namespace App\Filament\Resources\Tryouts;

use App\Filament\Resources\Tryouts\Pages\CreateTryout;
use App\Filament\Resources\Tryouts\Pages\EditTryout;
use App\Filament\Resources\Tryouts\Pages\ListTryouts;
use App\Filament\Resources\Tryouts\Schemas\TryoutForm;
use App\Filament\Resources\Tryouts\Tables\TryoutsTable;
use App\Models\Tryout;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TryoutResource extends Resource
{
    protected static ?string $model = Tryout::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return TryoutForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TryoutsTable::configure($table);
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
            'index' => ListTryouts::route('/'),
            'create' => CreateTryout::route('/create'),
            'edit' => EditTryout::route('/{record}/edit'),
        ];
    }
}
