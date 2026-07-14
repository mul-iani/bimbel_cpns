<?php

namespace App\Filament\Resources\HasilTryouts\Pages;

use App\Filament\Resources\HasilTryouts\HasilTryoutResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHasilTryout extends EditRecord
{
    protected static string $resource = HasilTryoutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
