<?php

namespace App\Filament\Resources\Vegetables\Pages;

use App\Filament\Resources\Vegetables\VegetablesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVegetables extends EditRecord
{
    protected static string $resource = VegetablesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
