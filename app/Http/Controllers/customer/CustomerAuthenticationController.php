<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\BaseAuthController;
use Illuminate\Http\Request;

class CustomerAuthenticationController extends BaseAuthController
{

    public function Logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    protected function getRole(): string
    {
        return "customer";
    }
}
