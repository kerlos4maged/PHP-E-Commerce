<?php

namespace App\Enums;

enum PaymentStatus: string
{
    //
    case Pending = "Pending";
    case Paid = "Paid";
    case Completed = "Completed";
    case Failed = "Failed";
    case Refunded = "Refunded";

    public function values(): string
    {
        return array_column(self::cases(), 'value');
    }
}
