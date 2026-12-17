@php $locale = app()->getLocale(); $other = $locale === 'es' ? 'en' : 'es'; @endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('editorial.name') }}</title>
    <meta name="description" content="{{ $description ?? __(config('editorial.description')) }}">
    <meta property="og:title" content="{{ $title ?? config('editorial.name') }}">
    <meta property="og:description" content="{{ $description ?? __(config('editorial.description')) }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $locale === 'es' ? 'es_ES' : 'en_US' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @foreach (config('app.locales') as $code)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ alternate_url($code) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ alternate_url('es') }}">
    <meta name="theme-color" content="#14213D">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:600,700,700i|inter:400,500,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
    <a class="skip" href="#main">{{ __('Saltar al contenido') }}</a>

    <header class="site-header">
        <div class="container site-header__inner">
            <a href="{{ lroute('home') }}" class="site-header__brand" aria-label="{{ __('Inicio de JDCEditorial') }}">
                <x-logo class="site-header__logo" />
            </a>
            <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="{{ __('Abrir menú') }}">
            <label for="nav-toggle" class="nav-toggle__btn" aria-hidden="true"><span></span></label>
            <nav class="site-nav" aria-label="{{ __('Principal') }}">
                <a href="{{ lroute('books.index') }}" @class(['is-active' => lroute_is('books.*')])>{{ __('Libros') }}</a>
                @foreach (app(\App\Support\Catalog::class)->series() as $s)
                    <a href="{{ lroute('series.show', $s['slug']) }}" @class(['is-active' => lroute_is('series.show') && request()->route('slug') === $s['slug']])>{{ $s['title'] }}</a>
                @endforeach
                <a href="{{ lroute('about') }}" @class(['is-active' => lroute_is('about')])>{{ __('La editorial') }}</a>
                <a href="{{ lroute('contact') }}" class="btn btn--small">{{ __('Contacto') }}</a>
                <a href="{{ alternate_url($other) }}" class="lang-switch" hreflang="{{ $other }}" lang="{{ $other }}" title="{{ $other === 'en' ? 'Read in English' : 'Leer en español' }}">{{ strtoupper($other) }}</a>
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container site-footer__grid">
            <div>
                <x-logo theme="light" class="site-footer__logo" />
                <p class="site-footer__tagline">{{ __(config('editorial.tagline')) }}.</p>
            </div>
            <div>
                <h4>{{ __('Explora') }}</h4>
                <a href="{{ lroute('books.index') }}">{{ __('Catálogo') }}</a>
                <a href="{{ lroute('about') }}">{{ __('La editorial') }}</a>
                <a href="{{ lroute('contact') }}">{{ __('Contacto') }}</a>
                <a href="{{ lroute('brand') }}">{{ __('Marca') }}</a>
            </div>
            <div>
                <h4>{{ __('Síguenos') }}</h4>
                <a href="https://instagram.com/{{ config('editorial.instagram') }}" target="_blank" rel="noopener">Instagram · {{ '@'.config('editorial.instagram') }}</a>
                <a href="mailto:{{ config('editorial.email') }}">{{ config('editorial.email') }}</a>
            </div>
            <div>
                <h4>{{ __('Legal') }}</h4>
                <a href="{{ lroute('legal.notice') }}">{{ __('Aviso legal') }}</a>
                <a href="{{ lroute('legal.privacy') }}">{{ __('Política de privacidad') }}</a>
                <a href="{{ lroute('legal.cookies') }}">{{ __('Política de cookies') }}</a>
            </div>
        </div>
        <div class="container site-footer__bottom">
            <p>© {{ date('Y') }} {{ config('editorial.name') }}. {{ __('Todos los derechos reservados.') }}</p>
            <p>{{ __('Amazon, Kindle y sus logotipos son marcas de Amazon.com, Inc. o sus filiales.') }}</p>
            <p><a href="{{ alternate_url('es') }}" hreflang="es" lang="es">Español</a> · <a href="{{ alternate_url('en') }}" hreflang="en" lang="en">English</a></p>
        </div>
    </footer>
</body>
</html>
