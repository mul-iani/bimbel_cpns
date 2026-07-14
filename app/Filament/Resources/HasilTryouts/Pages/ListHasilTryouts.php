<?php

namespace App\Filament\Resources\HasilTryouts\Pages;

use App\Filament\Resources\HasilTryouts\HasilTryoutResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHasilTryouts extends ListRecords
{
    protected static string $resource = HasilTryoutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
