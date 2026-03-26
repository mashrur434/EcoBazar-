<?php

namespace App\Filament\Resources\HotProducts;

use App\Filament\Resources\HotProducts\Pages\CreateHotProducts;
use App\Filament\Resources\HotProducts\Pages\EditHotProducts;
use App\Filament\Resources\HotProducts\Pages\ListHotProducts;
use App\Filament\Resources\HotProducts\Schemas\HotProductsForm;
use App\Filament\Resources\HotProducts\Tables\HotProductsTable;
use App\Models\HotProducts;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;


class HotProductsResource extends Resource
{
    protected static ?string $model = HotProducts::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    // protected static ?string $recordTitleAttribute = 'Hot_products';

    public static function form(Schema $schema): Schema
    {
        return HotProductsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HotProductsTable::configure($table);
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
            'index' => ListHotProducts::route('/'),
            'create' => CreateHotProducts::route('/create'),
            'edit' => EditHotProducts::route('/{record}/edit'),
        ];
    }
}
