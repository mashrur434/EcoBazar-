<?php

namespace App\Filament\Resources\HotProducts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;

class HotProductsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Repeater::make('image')
                ->relationship('image') // links to Product->images() relation
                ->schema([
                    FileUpload::make('image')
                        ->image()
                        ->directory('Hotproducts')
                        ->disk('public') // important
                        ->required(),
                ])
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('Price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),


               
                    
            ]);
    }
}
