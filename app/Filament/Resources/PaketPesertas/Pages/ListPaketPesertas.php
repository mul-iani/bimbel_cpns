<?php

namespace App\Filament\Resources\PaketPesertas\Pages;

use App\Filament\Resources\PaketPesertas\PaketPesertaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPaketPesertas extends ListRecords
{
    protected static string $resource = PaketPesertaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
