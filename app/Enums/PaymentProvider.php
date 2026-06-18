<?php

namespace App\Enums;

enum PaymentProvider: string
{
    //
    case Stripe = "Stripe";

    case Paypal = "Paypal";

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
