<?php

namespace App\Filament\Resources\Transfers\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use App\Models\Product;

class TransferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Repeater::make('items')
                    ->label('Items to transfer')
                    ->minItems(1)
                    ->schema([
                        Select::make('product_id')
                            ->label('Product')
                            ->options(fn() => Product::all()->pluck('name', 'id')->toArray())
                            ->searchable()
                            ->required(),
                        TextInput::make('qty')
                            ->label('Quantity')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->default(1),
                        Placeholder::make('subtotal')
                            ->label('Placeholder')
                            ->content(fn($get) => number_format(($get('qty') ?? 0), 0)),
                    ]),

                Textarea::make('note')
                    ->label('Notes')
                    ->rows(3)
                    ->nullable(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
