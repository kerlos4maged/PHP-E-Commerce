<?php

namespace App\Http\Controllers\delivery;

use App\Http\Controllers\BaseAuthController;

class DeliveryAuthenticationController extends BaseAuthController
{
    //
    protected function getRole(): string
    {
        return "delivery";
    }
}
