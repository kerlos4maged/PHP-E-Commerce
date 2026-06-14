<?php

namespace App\base;

use Illuminate\Http\JsonResponse;

class FaildResponse
{
    /**
     * Create a new class instance.
     */
    private string $innerMessage;
    private int $ineerStatusCode;

    public function __construct($message, $statusCode)
    {
        //
        $this->innerMessage = $message;
        $this->ineerStatusCode = $statusCode;
    }

    public function response(): JsonResponse
    {
        return response()->json([
            "Status" => "Faild",
            "Message" => $this->innerMessage
        ], $this->ineerStatusCode);
    }
}
