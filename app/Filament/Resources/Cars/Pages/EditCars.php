<?php

namespace App\Filament\Resources\Cars\Pages;

use App\Filament\Resources\Cars\CarsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCars extends EditRecord
{
    protected static string $resource = CarsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
