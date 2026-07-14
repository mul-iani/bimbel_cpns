<?php

namespace App\Filament\Resources\PaketPesertas\Pages;

use App\Filament\Resources\PaketPesertas\PaketPesertaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPaketPeserta extends EditRecord
{
    protected static string $resource = PaketPesertaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
