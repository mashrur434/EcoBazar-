<?php

namespace App\Filament\Resources\Items\Schemas;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;

use Filament\Schemas\Schema;


class ItemForm
{
   public static function configure(Schema $schema): Schema
{
    return $schema
        ->components([

            TextInput::make('name')
                ->required(),

            TextInput::make('Price')
                ->numeric(),

            Select::make('type')
                ->options([
                    'car' => 'Car',
                    'Hot_product' => 'Hot Product',
                    'vegetables' => 'Vegetable',
                ])
                ->required(),

            TextInput::make('quantity')
                ->numeric()
                ->default(1),

            FileUpload::make('image')
                ->disk('public')
                ->directory('items'),


            Section::make('Item Detail')
                ->relationship('detail')   // ✅ VERY IMPORTANT
                ->schema([

                    Textarea::make('description')
                        ->required(),

                    TextInput::make('weight')
                        ->numeric()
                        ->required(),
    
        ]),
        ]);
}
}
