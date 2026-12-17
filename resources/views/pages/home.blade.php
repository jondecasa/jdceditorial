@extends('layouts.app', ['title' => __(config('editorial.tagline'))])

@section('content')
    {{-- HERO --}}
    <section class="hero">
        <div class="container hero__grid">
            <div class="hero__text">
                <p class="kicker">{{ __('Editorial independiente') }}</p>
                <h1>{!! __('Historias que se <em>quedan</em> contigo.') !!}</h1>
                <p class="lead">{{ __('En JDCEditorial escribimos, diseñamos y publicamos libros para lectores que buscan mundos en los que perderse. En papel y en Kindle, a través de Amazon.') }}</p>
                <div class="hero__actions">
                    <a href="#saga" class="btn">{{ __('Descubre nuestra primera saga') }}</a>
                    <a href="{{ lroute('books.index') }}" class="btn btn--ghost">{{ __('Ver catálogo') }}</a>
                </div>
            </div>
            <div class="hero__books" aria-hidden="true">
                @foreach ($books->take(3) as $i => $book)
                    <x-book-cover :book="$book" size="lg" class="hero__book hero__book--{{ $i + 1 }}" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- SAGA DESTACADA --}}
    @foreach ($series as $s)
        <section class="section section--dark" id="saga" style="--accent: {{ $s['accent'] }}">
            <div class="container">
                <div class="section__head">
                    <p class="kicker kicker--gold">{{ $s['kicker'] }}</p>
                    <h2>{{ $s['title'] }}</h2>
                    <p class="lead">{{ $s['tagline'] }}</p>
                </div>
                <ol class="saga-row">
                    @foreach ($books->where('series', $s['key']) as $book)
                        <li>
                            <a href="{{ lroute('books.show', $book['slug']) }}">
                                <x-book-cover :book="$book" />
                                <span class="saga-row__num">@if ($s['is_saga']){{ __('Volumen') }} {{ $book['number'] }}@else{{ $book['age'] }}@endif</span>
                                <span class="saga-row__status">{{ $book['status_label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
                <p class="center"><a href="{{ lroute('series.show', $s['slug']) }}" class="btn btn--gold">{{ $s['is_saga'] ? __('Entrar en la saga') : __('Ver la colección') }}</a></p>
            </div>
        </section>
    @endforeach

    {{-- POR QUÉ JDC --}}
    <section class="section">
        <div class="container">
            <div class="section__head">
                <p class="kicker">{{ __('Cómo trabajamos') }}</p>
                <h2>{{ __('Libros hechos con oficio') }}</h2>
            </div>
            <div class="features">
                <div class="feature">
                    <span class="feature__icon">✒</span>
                    <h3>{{ __('Historias propias') }}</h3>
                    <p>{{ __('Cada libro nace en casa: de la primera idea al último punto, con tiempo y revisión.') }}</p>
                </div>
                <div class="feature">
                    <span class="feature__icon">❦</span>
                    <h3>{{ __('Diseño cuidado') }}</h3>
                    <p>{{ __('Portadas, maquetación e ilustraciones pensadas para que el libro también se disfrute con los ojos.') }}</p>
                </div>
                <div class="feature">
                    <span class="feature__icon">✦</span>
                    <h3>{{ __('Papel y digital') }}</h3>
                    <p>{{ __('Disponibles en tapa blanda y Kindle en Amazon, para que llegue a tus manos estés donde estés.') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CATÁLOGO --}}
    <section class="section section--paper">
        <div class="container">
            <div class="section__head section__head--row">
                <div>
                    <p class="kicker">{{ __('Catálogo') }}</p>
                    <h2>{{ __('Nuestros libros') }}</h2>
                </div>
                <a href="{{ lroute('books.index') }}" class="link-arrow">{{ __('Ver todos') }} →</a>
            </div>
            <div class="book-grid">
                @foreach ($books->take(8) as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="section cta">
        <div class="container cta__inner">
            <x-logo variant="symbol" class="cta__symbol" />
            <h2>{{ __('Sé el primero en saber cuándo sale') }}</h2>
            <p class="lead">{{ __('Seguimos el proceso de cada libro en Instagram: bocetos, portadas y fechas de lanzamiento.') }}</p>
            <div class="hero__actions hero__actions--center">
                <a href="https://instagram.com/{{ config('editorial.instagram') }}" class="btn" target="_blank" rel="noopener">{{ __('Síguenos en Instagram') }}</a>
                <a href="{{ lroute('contact') }}" class="btn btn--ghost">{{ __('Escríbenos') }}</a>
            </div>
        </div>
    </section>
@endsection
