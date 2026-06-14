<?php

namespace App\Http\Middleware;

use App\base\FaildResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsDelivery
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!request()->user() || !request()->user()->isDelivery()) {
            return (new FaildResponse("Unauthorized.", 403))->response();

        }
        return $next($request);
    }
}
