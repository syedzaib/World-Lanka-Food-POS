<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;


class ProductForm
{
    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('sku')
                ->label('SKU')
                ->unique()
                ->nullable(),
            TextInput::make('name')
                ->required(),
            Select::make('category_id')
                ->label('Category')
                ->relationship('category', 'name')
                ->nullable(),
            TextInput::make('retail_price')->numeric()->required()->default(0),
            TextInput::make('wholesale_price')->numeric()->required()->default(0),
            TextInput::make('thakubin_price')->numeric()->required()->default(0),
            Toggle::make('is_grocery')->label('Is Grocery?'),
            Toggle::make('show_on_frontend')->label('Show on Frontend?'),
        ]);
    }

    // Compatibility method expected by resources that call `::configure($schema)`
    public static function configure(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema->components([
            TextInput::make('sku')
                ->label('SKU')
                ->unique()
                ->nullable(),
            TextInput::make('name')
                ->required(),
            Select::make('category_id')
                ->label('Category')
                ->relationship('category', 'name')
                ->nullable(),
            TextInput::make('retail_price')->numeric()->required()->default(0),
            TextInput::make('wholesale_price')->numeric()->required()->default(0),
            TextInput::make('thakubin_price')->numeric()->required()->default(0),
            Toggle::make('is_grocery')->label('Is Grocery?'),
            Toggle::make('show_on_frontend')->label('Show on Frontend?'),
        ]);
    }
}
