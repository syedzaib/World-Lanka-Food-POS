<?php

namespace App\Filament\Resources\Sales\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Placeholder;
use App\Models\Product;

class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')
                ->label('Sale Type')
                ->options([
                    'retail' => 'Retail',
                    'wholesale' => 'Wholesale',
                    'thakubin' => 'Thakubin',
                ])
                ->reactive()
                ->required(),

            Select::make('payment_method')
                ->label('Payment Method')
                ->reactive()
                ->options(function (callable $get) {
                    $type = $get('type');
                    return match ($type) {
                        'wholesale' => [
                            'cash' => 'Cash',
                            'card' => 'Card',
                            'credit' => 'Credit',
                        ],
                        'thakubin' => [
                            'online_paid' => 'Online Paid',
                            'bank_transfer' => 'Bank Transfer',
                            'cod' => 'Cash On Delivery',
                        ],
                        default => [
                            'cash' => 'Cash',
                            'card' => 'Card',
                        ],
                    };
                })
                ->required(),

            TextInput::make('credit_name')
                ->label('Credit Customer/Company Name')
                ->visible(fn(callable $get) => $get('type') === 'wholesale' && $get('payment_method') === 'credit')
                ->nullable(),

            Repeater::make('items')
                ->label('Items')
                ->minItems(1)
                ->schema([
                    Select::make('product_id')
                        ->label('Product')
                        ->options(fn() => Product::all()->pluck('name', 'id')->toArray())
                        ->reactive()
                        ->required(),

                    TextInput::make('qty')
                        ->label('Quantity')
                        ->numeric()
                        ->required()
                        ->default(1),

                    TextInput::make('price')
                        ->label('Price')
                        ->numeric()
                        ->required()
                        ->reactive()
                        ->afterStateHydrated(function (callable $set, callable $get, $state) {
                            // On edit, preserve existing state value
                            if ($state !== null) {
                                $set('price', $state);
                            }
                        })
                        ->afterStateUpdated(function (callable $set, callable $get, $state) {
                            // When product_id changes, auto-fill price
                            $productId = $get('product_id');
                            $saleType = $get('../../type') ?? 'retail'; // Parent component type
                            if (!$productId) {
                                $set('price', 0);
                                return;
                            }
                            $product = Product::find($productId);
                            if (!$product) {
                                $set('price', 0);
                                return;
                            }
                            $price = match ($saleType) {
                                'wholesale' => $product->wholesale_price ?? $product->retail_price ?? 0,
                                'thakubin' => $product->thakubin_price ?? $product->retail_price ?? 0,
                                default => $product->retail_price ?? 0,
                            };
                            $set('price', $price);
                        })
                        ->default(function (callable $get) {
                            $productId = $get('product_id');
                            $saleType = $get('../../type') ?? 'retail';
                            if (!$productId) return 0;
                            $product = Product::find($productId);
                            if (!$product) return 0;
                            return match ($saleType) {
                                'wholesale' => $product->wholesale_price ?? $product->retail_price ?? 0,
                                'thakubin' => $product->thakubin_price ?? $product->retail_price ?? 0,
                                default => $product->retail_price ?? 0,
                            };
                        }),

                    Placeholder::make('subtotal')
                        ->label('Subtotal')
                        ->content(fn(callable $get) => number_format(($get('qty') ?? 0) * ($get('price') ?? 0), 2)),
                ]),
        ]);
    }
}
