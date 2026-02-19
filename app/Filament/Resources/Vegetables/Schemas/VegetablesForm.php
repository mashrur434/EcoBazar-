<?php

namespace App\Filament\Resources\Vegetables\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VegetablesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->image()
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('Price')
                    ->required()
                    ->numeric(),
            ]);
    }
}
