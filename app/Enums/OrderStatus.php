<?php

namespace App\Enums;

enum OrderStatus: string
{
    //
    case Pending = "Pending";
    case Paid = "Paid";
    case Processing = "Processing";
    case Shipped = "Shipped";
    case Delivered = "Delivered";
    case Cancelled = "Cancelled";

    public function values(): string
    {
        return array_column(self::cases(), 'value');
    }
}
