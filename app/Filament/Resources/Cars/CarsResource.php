<?php

namespace App\Filament\Resources\Cars;

use App\Filament\Resources\Cars\Pages\CreateCars;
use App\Filament\Resources\Cars\Pages\EditCars;
use App\Filament\Resources\Cars\Pages\ListCars;
use App\Filament\Resources\Cars\Schemas\CarsForm;
use App\Filament\Resources\Cars\Tables\CarsTable;
use App\Models\Cars;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CarsResource extends Resource
{
    protected static ?string $model = Cars::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'cars';

    public static function form(Schema $schema): Schema
    {
        return CarsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CarsTable::configure($table);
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
            'index' => ListCars::route('/'),
            'create' => CreateCars::route('/create'),
            'edit' => EditCars::route('/{record}/edit'),
        ];
    }
}
