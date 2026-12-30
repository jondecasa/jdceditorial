<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Acceso de solo lectura al catálogo definido en config/catalog.php.
 *
 * Cada libro o colección se identifica por su clave (el slug en español). Los textos
 * en otro idioma van en un bloque con el código del idioma (p. ej. 'en' => [...]) que
 * sobrescribe los campos del español; puede incluir su propio 'slug' para la URL.
 */
class Catalog
{
    public const STATUS_LABELS = [
        'proximamente' => 'Próximamente',
        'preventa' => 'Preventa',
        'disponible' => 'Disponible',
    ];

    public function books(): Collection
    {
        return collect(config('catalog.books', []))
            ->map(fn (array $book, string $key) => $this->hydrateBook($key, $book))
            ->sortBy([['series', 'asc'], ['number', 'asc']])
            ->values();
    }

    /** Busca un libro por su slug en el idioma actual. */
    public function book(string $slug): ?array
    {
        return $this->books()->firstWhere('slug', $slug);
    }

    public function series(): Collection
    {
        return collect(config('catalog.series', []))
            ->map(fn (array $series, string $key) => $this->hydrateSeries($key, $series))
            ->values();
    }

    /** Busca una colección por su slug en el idioma actual. */
    public function oneSeries(string $slug): ?array
    {
        return $this->series()->firstWhere('slug', $slug);
    }

    public function booksInSeries(string $key): Collection
    {
        return $this->books()->where('series', $key)->sortBy('number')->values();
    }

    public function translateBookSlug(string $slug, string $to): ?string
    {
        return $this->translateSlug('catalog.books', $slug, $to);
    }

    public function translateSeriesSlug(string $slug, string $to): ?string
    {
        return $this->translateSlug('catalog.series', $slug, $to);
    }

    /** Traduce el slug de la URL actual (en el idioma actual) al de otro idioma. */
    private function translateSlug(string $config, string $slug, string $to): ?string
    {
        $from = app()->getLocale();
        foreach (config($config, []) as $key => $item) {
            if ($this->slugIn($key, $item, $from) === $slug) {
                return $this->slugIn($key, $item, $to);
            }
        }

        return null;
    }

    private function slugIn(string $key, array $item, string $locale): string
    {
        return $locale === 'es' ? $key : ($item[$locale]['slug'] ?? $key);
    }

    /** Aplica los textos del idioma actual y quita los bloques de idioma. */
    private function localize(string $key, array $item): array
    {
        $locale = app()->getLocale();
        $overrides = $locale !== 'es' ? ($item[$locale] ?? []) : [];
        foreach (config('app.locales', ['es']) as $code) {
            if ($code !== 'es') {
                unset($item[$code]);
            }
        }

        $item = array_merge($item, $overrides);
        $item['key'] = $key;
        $item['slug'] = $overrides['slug'] ?? $key;

        return $item;
    }

    private function hydrateBook(string $key, array $book): array
    {
        $book = array_merge([
            'series' => null, 'number' => null, 'subtitle' => null, 'synopsis' => '',
            'status' => 'proximamente', 'release' => null, 'age' => null, 'pages' => null,
            'formats' => [], 'languages' => [], 'cover' => null, 'amazon' => [], 'aspect' => null,
        ], $this->localize($key, $book));

        $series = $book['series'] ? $this->localize($book['series'], config("catalog.series.{$book['series']}", [])) : null;

        $book['status_label'] = __(self::STATUS_LABELS[$book['status']] ?? ucfirst($book['status']));
        $book['series_title'] = $series['title'] ?? null;
        $book['series_slug'] = $series['slug'] ?? null;
        $book['accent'] = $series['accent'] ?? null;
        $book['series_type'] = $series['type'] ?? 'saga';
        $book['amazon'] = array_filter($book['amazon']);

        // Contraportada: 'back' explícito o, por convención, la portada con sufijo -contra (img/libros/x.jpg → x-contra.jpg).
        $back = $book['back'] ?? ($book['cover'] ? preg_replace('/(\.\w+)$/', '-contra$1', $book['cover']) : null);
        $book['back'] = $back && is_file(public_path($back)) ? $back : null;

        // Fotos del interior, por convención: img/libros/interior/<portada>-1.jpg, -2.jpg…
        $book['interior'] = [];
        if ($book['cover']) {
            $base = dirname($book['cover']).'/interior/'.pathinfo($book['cover'], PATHINFO_FILENAME);
            for ($i = 1; is_file(public_path("$base-$i.jpg")); $i++) {
                $book['interior'][] = "$base-$i.jpg";
            }
        }

        return $book;
    }

    private function hydrateSeries(string $key, array $series): array
    {
        $series = array_merge([
            'kicker' => null, 'tagline' => null, 'description' => '', 'status' => 'proximamente',
            'accent' => '#7A2E3A', 'places' => [], 'characters' => [], 'map' => null, 'type' => 'saga',
        ], $this->localize($key, $series));

        $series['status_label'] = __(self::STATUS_LABELS[$series['status']] ?? ucfirst($series['status']));
        $series['is_saga'] = $series['type'] === 'saga';

        return $series;
    }
}
