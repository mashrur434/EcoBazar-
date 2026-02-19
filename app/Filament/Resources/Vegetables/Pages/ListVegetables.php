<?php

namespace App\Filament\Resources\Vegetables\Pages;

use App\Filament\Resources\Vegetables\VegetablesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVegetables extends ListRecords
{
    protected static string $resource = VegetablesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
