<?php

namespace App\Filament\Resources\HotProducts\Pages;

use App\Filament\Resources\HotProducts\HotProductsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHotProducts extends EditRecord
{
    protected static string $resource = HotProductsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
