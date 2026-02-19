<?php

namespace App\Filament\Resources\Vegetables;

use App\Filament\Resources\Vegetables\Pages\CreateVegetables;
use App\Filament\Resources\Vegetables\Pages\EditVegetables;
use App\Filament\Resources\Vegetables\Pages\ListVegetables;
use App\Filament\Resources\Vegetables\Schemas\VegetablesForm;
use App\Filament\Resources\Vegetables\Tables\VegetablesTable;
use App\Models\Vegetables;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VegetablesResource extends Resource
{
    protected static ?string $model = Vegetables::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Vegetables';

    public static function form(Schema $schema): Schema
    {
        return VegetablesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VegetablesTable::configure($table);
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
            'index' => ListVegetables::route('/'),
            'create' => CreateVegetables::route('/create'),
            'edit' => EditVegetables::route('/{record}/edit'),
        ];
    }
}
