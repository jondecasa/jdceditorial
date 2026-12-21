<?php

use App\Support\Catalog;

if (! function_exists('lroute')) {
    /**
     * URL de una ruta con nombre en el idioma actual (o en el indicado).
     * Las rutas en español no llevan prefijo; las demás se llaman "<idioma>.<nombre>".
     */
    function lroute(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route($locale === 'es' ? $name : "$locale.$name", $parameters);
    }
}

if (! function_exists('lroute_is')) {
    /** Indica si la ruta actual es $pattern en cualquier idioma. */
    function lroute_is(string $pattern): bool
    {
        return request()->routeIs($pattern) || request()->routeIs('*.'.$pattern);
    }
}

if (! function_exists('alternate_url')) {
    /**
     * La misma página en otro idioma (para el selector de idioma y las etiquetas hreflang).
     * Traduce también el slug de libros y colecciones.
     */
    function alternate_url(string $locale): string
    {
        $route = request()->route();
        $name = $route?->getName();
        if (! $name) {
            return lroute('home', [], $locale);
        }

        $base = preg_replace('/^[a-z]{2}\./', '', $name);
        // Solo los parámetros de la URL (Route::view añade 'view', 'data' y 'status').
        $params = array_intersect_key($route->parameters(), array_flip($route->parameterNames()));
        $catalog = app(Catalog::class);

        if (isset($params['slug'])) {
            $params['slug'] = match ($base) {
                'books.show' => $catalog->translateBookSlug($params['slug'], $locale),
                'series.show' => $catalog->translateSeriesSlug($params['slug'], $locale),
                default => $params['slug'],
            } ?? $params['slug'];
        }

        return lroute($base, $params, $locale);
    }
}

if (! function_exists('zoom_asset')) {
    /** Versión grande de una imagen de libro (img/libros/zoom/….webp) o la propia imagen si no existe. */
    function zoom_asset(string $path): string
    {
        $zoom = preg_replace('#^img/libros/(.+)\.\w+$#', 'img/libros/zoom/$1.webp', $path);
        $path = is_file(public_path($zoom)) ? $zoom : $path;

        return asset($path).'?v='.@filemtime(public_path($path));
    }
}
