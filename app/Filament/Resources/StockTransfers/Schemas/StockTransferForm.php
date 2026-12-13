<?php

namespace App\Filament\Resources\StockTransfers\Schemas;

use App\Models\StockMovement;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

class StockTransferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('from_warehouse_id')
                    ->relationship('fromWarehouse', 'name')
                    ->required()
                    ->live()
                    ->helperText(function (Get $get): ?HtmlString {
                        $stock = self::stockByLocation($get);

                        if ($stock->isEmpty()) {
                            return null;
                        }

                        $lines = $stock->map(fn (StockMovement $row) => e($row->warehouseLocation->full_location)
                            .': '.number_format((float) $row->on_hand, 3));

                        return new HtmlString(
                            $lines->implode('<br>')
                            .'<br><strong>Total: '.number_format((float) $stock->sum('on_hand'), 3).'</strong>'
                        );
                    })
                    ->afterStateUpdated(fn (Set $set) => $set('items', [])),
                Select::make('to_warehouse_id')
                    ->relationship('toWarehouse', 'name')
                    ->different('from_warehouse_id')
                    ->required(),
                Repeater::make('items')
                    ->relationship('items')
                    ->hiddenOn('edit')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('product_id')
                            ->distinct()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->required()
                            ->relationship(
                                name: 'product',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query, Get $get): Builder {
                                    $warehouseId = $get('../../from_warehouse_id');

                                    if (! $warehouseId) {
                                        return $query->whereRaw('1 = 0');
                                    }

                                    return $query->whereIn('products.id', StockMovement::query()
                                        ->select('product_id')
                                        ->whereHas('warehouseLocation', fn (Builder $q) => $q->where('warehouse_id', $warehouseId))
                                        ->groupBy('product_id')
                                        ->havingRaw('SUM(quantity) > 0'));
                                },
                            ),
                        TextInput::make('quantity')
                            ->numeric()
                            ->required()
                            ->minValue(0.001)
                            ->maxValue(fn (Get $get): float => round((float) self::stockByLocation($get)->sum('on_hand'), 3)),
                    ]),
            ]);
    }

    private static function stockByLocation(Get $get): Collection
    {
        $productId = $get('product_id');
        $warehouseId = $get('../../from_warehouse_id');

        if (! $productId || ! $warehouseId) {
            return collect();
        }

        return StockMovement::query()
            ->onHandByLocation((int) $productId, (int) $warehouseId)
            ->with('warehouseLocation')
            ->get();
    }
}
