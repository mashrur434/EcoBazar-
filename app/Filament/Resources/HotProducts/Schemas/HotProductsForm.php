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
                 // links to Product->images() relation
                
                    FileUpload::make('image')
                        ->image()
                        ->directory('Hotproducts')
                        ->disk('public') // important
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
