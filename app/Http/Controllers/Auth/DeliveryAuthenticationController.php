<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeliveryAuthenticationController extends BaseAuthController
{
    //
    protected function getRole(): string
    {
        return "delivery";
    }
}
