<?php

namespace App\Filament\Resources\Tryouts\Pages;

use App\Filament\Resources\Tryouts\TryoutResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTryout extends EditRecord
{
    protected static string $resource = TryoutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
