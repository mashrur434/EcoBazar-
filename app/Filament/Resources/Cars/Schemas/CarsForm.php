<?php

namespace App\Filament\Resources\Cars\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CarsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 FileUpload::make('image')
                        ->image()
                        ->directory('Cars')
                        ->disk('public') // important
                        ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('Price')
                    ->required()
                    ->numeric(),
            ]);
    }
}
