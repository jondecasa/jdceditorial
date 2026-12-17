<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Fija el idioma de la petición según el grupo de rutas (es en la raíz, en bajo /en).
 */
class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale = 'es')
    {
        app()->setLocale(in_array($locale, config('app.locales', ['es']), true) ? $locale : 'es');

        return $next($request);
    }
}
