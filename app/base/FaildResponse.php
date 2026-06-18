<?php

namespace App\base;

use Illuminate\Http\JsonResponse;

class FaildResponse
{
    /**
     * Create a new class instance.
     */


    public static function response($message, $statusCode): JsonResponse
    {
        return response()->json([
            "Status" => "Faild",
            "Message" => $message
        ], $statusCode);
    }
}
