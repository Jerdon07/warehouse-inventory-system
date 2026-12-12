<?php

namespace App\Filament\Resources\StockTransfers\Actions;

use App\Actions\DispatchStockTransfer;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\WarehouseLocation;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\ValidationException;

class DispatchStockTransferAction
{
    public static function make(): Action
    {
        return Action::make('dispatch')
            ->icon(Heroicon::ArrowsRightLeft)
            ->visible(fn (StockTransfer $record): bool => auth()->user()->can('dispatch', $record))
            ->fillForm(fn (StockTransfer $record): array => [
                'items' => $record->items()->with('product')->get()->map(fn ($item) => [
                    'id' => $item->id,
                    'product' => $item->product->name,
                    'requested' => $item->quantity,
                    'picks' => self::suggestPicks($record, $item->product_id, (float) $item->quantity),
                ])->all(),
            ])
            ->schema([
                Repeater::make('items')
                    ->addable(false)->deletable(false)->reorderable(false)
                    ->schema([
                        Hidden::make('id'),
                        TextInput::make('product')->disabled()->dehydrated(false),
                        TextInput::make('requested')->disabled()->dehydrated(false),
                        Repeater::make('picks')
                            ->schema([
                                Select::make('warehouse_location_id')
                                    ->label('Location')
                                    ->required()
                                    ->options(fn (StockTransfer $record) => WarehouseLocation::query()
                                        ->where('warehouse_id', $record->from_warehouse_id)
                                        ->get()
                                        ->pluck('full_location', 'id')),
                                TextInput::make('quantity')->numeric()->required()->minValue(0.001),
                            ])
                            ->helperText('Suggested from current stock. Change it to match what you actually picked.'),
                    ]),
            ])
            ->action(function (StockTransfer $record, array $data, Action $action): void {
                try {
                    app(DispatchStockTransfer::class)->handle($record, $data['items'], auth()->user());
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->danger()
                        ->title('Dispatch failed')
                        ->body($exception->getMessage())
                        ->persistent()
                        ->send();

                    $action->halt();
                }

                Notification::make()->success()->title('Transfer dispatched')->send();
            });
    }

    private static function suggestPicks(StockTransfer $transfer, int $productId, float $needed): array
    {
        $available = StockMovement::query()
            ->where('product_id', $productId)
            ->whereHas('warehouseLocation', fn ($query) => $query->where('warehouse_id', $transfer->from_warehouse_id))
            ->selectRaw('warehouse_location_id, SUM(quantity) as on_hand')
            ->groupBy('warehouse_location_id')
            ->havingRaw('SUM(quantity) > 0')
            ->orderByDesc('on_hand')
            ->pluck('on_hand', 'warehouse_location_id');

        $picks = [];

        foreach ($available as $locationId => $onHand) {
            if ($needed <= 0) {
                break;
            }

            $quantity = round(min($needed, (float) $onHand), 3);
            $picks[] = ['warehouse_location_id' => $locationId, 'quantity' => $quantity];
            $needed = round($needed - $quantity, 3);
        }

        return $picks;
    }
}
