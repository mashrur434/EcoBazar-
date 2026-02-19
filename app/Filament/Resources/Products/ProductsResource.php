<?php

// namespace App\Filament\Resources\Products;

// use App\Filament\Resources\Products\Pages\CreateProducts;
// use App\Filament\Resources\Products\Pages\EditProducts;
// use App\Filament\Resources\Products\Pages\ListProducts;
// use App\Filament\Resources\Products\Schemas\ProductsForm;
// use App\Filament\Resources\Products\Tables\ProductsTable;
// use App\Models\Products;
// use BackedEnum;
// use Filament\Resources\Resource;
// use Filament\Schemas\Schema;
// use Filament\Support\Icons\Heroicon;
// use Filament\Tables\Table;
// use Filament\Tables\Columns\TextColumn;

// class ProductsResource extends Resource
// {
//     protected static ?string $model = Products::class;

//     protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

//     protected static ?string $recordTitleAttribute = 'NewProducts';

//     public static function form(Schema $schema): Schema
//     {
//         return ProductsForm::configure($schema);
//     }

//     public static function table(Table $table): Table
// {
//     return $table
//         ->columns([
//             Tables\Columns\TextColumn::make('name')->searchable(),
//             Tables\Columns\TextColumn::make('brand')->searchable(),
//             Tables\Columns\TextColumn::make('price')->sortable(),
//             Tables\Columns\TextColumn::make('country')->sortable(),
//             Tables\Columns\TextColumn::make('created_at')->dateTime(),
//         ])
//         ->filters([])
//         ->actions([
//             Tables\Actions\EditAction::make(),
//         ])
//         ->bulkActions([
//             Tables\Actions\DeleteBulkAction::make(),
//         ]);
// }


//     public static function getRelations(): array
//     {
//         return [
//             //
//         ];
//     }

//     public static function getPages(): array
//     {
//         return [
//             'index' => ListProducts::route('/'),
//             'create' => CreateProducts::route('/create'),
//             'edit' => EditProducts::route('/{record}/edit'),
//         ];
//     }
// }


namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProducts;
use App\Filament\Resources\Products\Pages\EditProducts;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Schemas\ProductsForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Products;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductsResource extends Resource
{
    protected static ?string $model = Products::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ProductsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProducts::route('/create'),
            'edit' => EditProducts::route('/{record}/edit'),
        ];
    }
}
