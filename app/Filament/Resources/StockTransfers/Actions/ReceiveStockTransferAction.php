<?php

namespace App\Filament\Resources\StockTransfers\Actions;

use App\Actions\ReceiveStockTransfer;
use App\Models\Product;
use App\Models\StockTransfer;
use App\Models\WarehouseLocation;
use App\StockMovementType;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\ValidationException;

class ReceiveStockTransferAction
{
    public static function make(): Action
    {
        return Action::make('receive')
            ->icon(Heroicon::InboxArrowDown)
            ->visible(fn (StockTransfer $record): bool => auth()->user()->can('receive', $record))
            ->fillForm(function (StockTransfer $record): array {
                $sent = $record->stockMovements()
                    ->where('movement_type', StockMovementType::TransferOut)
                    ->selectRaw('product_id, -SUM(quantity) as sent')
                    ->groupBy('product_id')
                    ->pluck('sent', 'product_id');

                $names = Product::withTrashed()->whereKey($sent->keys())->pluck('name', 'id');

                return [
                    'items' => $sent->map(fn ($quantity, $productId) => [
                        'product_id' => $productId,
                        'product' => $names[$productId],
                        'sent' => $quantity,
                        'receipts' => [[]],
                    ])->values()->all(),
                ];
            })
            ->schema([
                Repeater::make('items')
                    ->addable(false)->deletable(false)->reorderable(false)
                    ->schema([
                        Hidden::make('product_id'),
                        TextInput::make('product')->disabled()->dehydrated(false),
                        TextInput::make('sent')->disabled()->dehydrated(false),
                        Repeater::make('receipts')
                            ->helperText('Remove all rows if nothing arrived.')
                            ->schema([
                                Select::make('warehouse_location_id')
                                    ->label('Location')
                                    ->required()
                                    ->options(fn (StockTransfer $record) => WarehouseLocation::query()
                                        ->where('warehouse_id', $record->to_warehouse_id)
                                        ->get()
                                        ->pluck('full_location', 'id')),
                                TextInput::make('quantity')->numeric()->required()->minValue(0.001),
                            ]),
                    ]),
                Textarea::make('receipt_notes')->label('Shortage notes'),
            ])
            ->action(function (StockTransfer $record, array $data, Action $action): void {
                try {
                    app(ReceiveStockTransfer::class)
                        ->handle($record, $data['items'], $data['receipt_notes'], auth()->user());
                } catch (ValidationException $exception) {
                    Notification::make()->danger()->title($exception->getMessage())->send();
                    $action->halt();
                }
            });
    }
}