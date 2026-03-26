<?php

namespace App\Filament\Resources\Items\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class ItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->columns([

            
            TextColumn::make('name'),
            TextColumn::make('Price'),
            TextColumn::make('type'),
            ImageColumn::make('image')
                ->disk('public'),
            TextColumn::make('quantity'),

             TextColumn::make('detail.description')
                ->label('Description')
                ->limit(30),   // optional (short text)

            TextColumn::make('detail.weight')
                ->label('Weight'),
        ])
        ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
