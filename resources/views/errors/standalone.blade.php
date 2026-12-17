{{-- Error del servidor: página autónoma con la marca, sin depender del catálogo ni del menú. --}}
@php
    $code = (isset($exception) && method_exists($exception, 'getStatusCode')) ? $exception->getStatusCode() : $code;
    $en = request()->segment(1) === 'en';
    app()->setLocale($en ? 'en' : 'es');
    $heading = __($heading);
    $text = __($text);
    $home = url($en ? '/en' : '/');
@endphp
<!DOCTYPE html>
<html lang="{{ $en ? 'en' : 'es' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $heading }} · JDCEditorial</title>
    <meta name="theme-color" content="#14213D">
    <link rel="icon" href="{{ url('favicon.svg') }}" type="image/svg+xml">
    <link href="https://fonts.bunny.net/css?family=playfair-display:600,700,700i|inter:400,500,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a href="{{ $home }}" class="site-header__brand" aria-label="JDCEditorial">
                <x-logo class="site-header__logo" />
            </a>
        </div>
    </header>
    <main id="main">
        <section class="error-page">
            <div class="container error-page__inner">
                <x-logo variant="symbol" class="error-page__symbol" />
                <p class="error-page__code">{{ __('Error') }} {{ $code }}</p>
                <h1>{{ $heading }}</h1>
                <p class="lead">{{ $text }}</p>
                <div class="hero__actions hero__actions--center">
                    <a href="{{ $home }}" class="btn">{{ __('Volver al inicio') }}</a>
                </div>
            </div>
        </section>
    </main>
    <footer class="site-footer">
        <div class="container site-footer__bottom">
            <p>© {{ date('Y') }} JDCEditorial</p>
        </div>
    </footer>
</body>
</html>
