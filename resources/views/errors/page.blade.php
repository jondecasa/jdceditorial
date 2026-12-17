{{-- Página de error dentro de la web (cabecera, menú y pie). Recibe textos en español y los traduce. --}}
@php
    $code = (isset($exception) && method_exists($exception, 'getStatusCode')) ? $exception->getStatusCode() : $code;
    app()->setLocale(request()->segment(1) === 'en' ? 'en' : 'es');
    $heading = __($heading);
    $text = __($text);
@endphp
@extends('layouts.app', ['title' => $heading])

@section('content')
    <section class="error-page">
        <div class="container error-page__inner">
            <x-logo variant="symbol" class="error-page__symbol" />
            <p class="error-page__code">{{ __('Error') }} {{ $code }}</p>
            <h1>{{ $heading }}</h1>
            <p class="lead">{{ $text }}</p>
            <div class="hero__actions hero__actions--center">
                <a href="{{ lroute('home') }}" class="btn">{{ __('Volver al inicio') }}</a>
                <a href="{{ lroute('books.index') }}" class="btn btn--ghost">{{ __('Ver el catálogo') }}</a>
            </div>
        </div>
    </section>
@endsection
