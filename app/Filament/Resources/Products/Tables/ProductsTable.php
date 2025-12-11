<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\BooleanColumn;


class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('sku')->label('SKU')->sortable()->searchable(),
            TextColumn::make('name')->sortable()->searchable(),
            TextColumn::make('category.name')->label('Category')->sortable()->searchable(),
            TextColumn::make('retail_price')->money('PKR')->sortable(),
            TextColumn::make('wholesale_price')->money('PKR')->sortable(),
            TextColumn::make('thakubin_price')->money('PKR')->sortable(),
            BooleanColumn::make('is_grocery')->label('Grocery'),
            BooleanColumn::make('show_on_frontend')->label('Visible Frontend'),
            // Keep your timestamps
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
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
