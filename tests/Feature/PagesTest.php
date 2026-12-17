<?php

namespace Tests\Feature;

use Tests\TestCase;

/** Comprueba que todas las páginas públicas cargan y que los errores usan la marca. */
class PagesTest extends TestCase
{
    public function test_all_public_pages_load(): void
    {
        $catalog = config('catalog');
        $urls = ['/', '/libros', '/sobre-nosotros', '/contacto', '/marca', '/aviso-legal', '/privacidad', '/cookies',
            '/en', '/en/books', '/en/about', '/en/contact', '/en/brand', '/en/legal-notice', '/en/privacy', '/en/cookies'];

        foreach ($catalog['series'] as $slug => $s) {
            $urls[] = "/colecciones/$slug";
            $urls[] = '/en/series/'.($s['en']['slug'] ?? $slug);
        }
        foreach ($catalog['books'] as $slug => $b) {
            $urls[] = "/libros/$slug";
            $urls[] = '/en/books/'.($b['en']['slug'] ?? $slug);
        }

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_not_found_page_is_branded(): void
    {
        $this->get('/no-existe')->assertNotFound()->assertSee('Esta página no existe')->assertSee('Volver al inicio')->assertDontSee('Laravel');
        $this->get('/en/nope')->assertNotFound()->assertSee('This page does not exist')->assertDontSee('Laravel');
    }
}
