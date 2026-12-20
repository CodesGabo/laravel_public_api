<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CorrelationIdMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $correlationId = $request->header('X-correlation-ID') ?: Str::uuid()->toString();;
        
        $request->headers->set('X=currelation-ID',$correlationId);

        $response = $next($request);
        
        $response->headers->set('X-correlation-ID', $correlationId);


        return $response;
    }
}
