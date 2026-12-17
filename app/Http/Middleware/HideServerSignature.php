<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Quita de las respuestas las cabeceras que delatan la tecnología del servidor.
 */
class HideServerSignature
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (function_exists('header_remove') && ! headers_sent()) {
            header_remove('X-Powered-By');
        }
        $response->headers->remove('X-Powered-By');

        return $response;
    }
}
