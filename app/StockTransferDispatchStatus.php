<?php

namespace App;

enum StockTransferDispatchStatus: string
{
    case Draft = 'draft';
    case Dispatched = 'dispatched';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Draft => 'The dispatch is drafted and is not yet sent',
            self::Dispatched => 'The stock transfer has been dispatched',
            self::Cancelled => 'The stock transfer dispatch has been cancelled.',
        };
    }
}
