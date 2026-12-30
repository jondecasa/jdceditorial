@extends('layouts.app', ['title' => $series['title'], 'description' => $series['tagline']])

@section('content')
    <section class="series-hero" style="--accent: {{ $series['accent'] }}">
        <div class="container series-hero__grid">
            <div>
                <p class="kicker kicker--gold">{{ $series['kicker'] }}</p>
                <h1>{{ $series['title'] }}</h1>
                <p class="lead">{{ $series['tagline'] }}</p>
                <p>{{ $series['description'] }}</p>
                <div class="hero__actions">
                    <a href="#libros" class="btn btn--gold">{{ $series['is_saga'] ? __('Ver los libros') : __('Ver los cuadernos') }}</a>
                    @if ($series['places'])<a href="#mundo" class="btn btn--ghost-light">{{ __('Explorar el mundo') }}</a>@endif
                </div>
            </div>
            <div class="hero__books" aria-hidden="true">
                @foreach ($books->take(3) as $i => $book)
                    <x-book-cover :book="$book" size="lg" class="hero__book hero__book--{{ $i + 1 }}" />
                @endforeach
            </div>
        </div>
    </section>

    @if ($series['places'])
        <section class="section" id="mundo">
            <div class="container">
                <div class="section__head"><p class="kicker">{{ __('El mundo') }}</p><h2>{{ __('Donde ocurre todo') }}</h2></div>
                <div class="features features--places">
                    @foreach ($series['places'] as $place)
                        <div class="feature"><h3>{{ $place['name'] }}</h3><p>{{ $place['text'] }}</p></div>
                    @endforeach
                </div>
                @if ($series['map'])
                    <figure class="world-map">
                        <a href="{{ zoom_asset($series['map']['image']) }}" target="_blank" rel="noopener" aria-label="{{ __('Ampliar el mapa') }}">
                            <img src="{{ asset($series['map']['image']) }}?v={{ @filemtime(public_path($series['map']['image'])) }}" alt="{{ $series['map']['alt'] }}" width="920" height="1440" loading="lazy">
                        </a>
                        <figcaption>{{ __('Pulsa el mapa para verlo en grande.') }}</figcaption>
                    </figure>
                @endif
            </div>
        </section>
    @endif

    @if ($series['characters'])
        <section class="section section--paper" id="personajes">
            <div class="container">
                <div class="section__head"><p class="kicker">{{ __('Personajes') }}</p><h2>{{ __('Quién es quién') }}</h2></div>
                <div class="characters">
                    @foreach ($series['characters'] as $c)
                        <div class="character">
                            @if (! empty($c['image']))<img src="{{ asset($c['image']) }}?v={{ @filemtime(public_path($c['image'])) }}" alt="{{ $c['name'] }}" loading="lazy">@else<div class="character__initial">{{ mb_substr($c['name'], 0, 1) }}</div>@endif
                            <h3>{{ $c['name'] }}</h3>
                            @if (! empty($c['role']))<p class="character__role">{{ $c['role'] }}</p>@endif
                            <p>{{ $c['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section" id="libros">
        <div class="container">
            <div class="section__head"><p class="kicker">{{ $series['is_saga'] ? __('Orden de lectura') : __('Sin orden: elige el que necesites') }}</p><h2>{{ $series['is_saga'] ? __('Los libros') : __('Los cuadernos') }}</h2></div>
            @if (! $series['is_saga'])
                @foreach ($books->groupBy(fn ($b) => $b['age'] ?? '') as $age => $group)
                    <div class="age-group">
                        @if ($age)<h3 class="age-group__title"><span>{{ $age }}</span></h3>@endif
                        <div class="book-grid book-grid--workbooks">
                            @foreach ($group as $book)
                                <article class="book-card">
                                    <a href="{{ lroute('books.show', $book['slug']) }}" class="book-card__link">
                                        <div class="book-card__cover"><x-book-cover :book="$book" /></div>
                                        <h3 class="book-card__title">{{ $book['title'] }}</h3>
                                        <p class="book-card__hook">{{ \Illuminate\Support\Str::before($book['synopsis'], "\n\n") }}</p>
                                    </a>
                                    @if ($book['status'] !== 'disponible')<p class="book-card__status">{{ $book['status_label'] }}</p>@endif
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @else
            <div class="series-books">
                @foreach ($books as $book)
                    <article class="series-book">
                        <a href="{{ lroute('books.show', $book['slug']) }}"><x-book-cover :book="$book" /></a>
                        <div>
                            @php $kicker = $series['is_saga'] ? __('Volumen').' '.$book['number'] : ($book['age'] ?? ''); @endphp
                            <p class="kicker">{{ $kicker }}{{ $book['status'] !== 'disponible' ? ' · '.$book['status_label'] : '' }}</p>
                            <h3><a href="{{ lroute('books.show', $book['slug']) }}">{{ $book['title'] }}</a></h3>
                            @if ($book['subtitle'])<p class="book-card__subtitle">{{ $book['subtitle'] }}</p>@endif
                            <p>{{ \Illuminate\Support\Str::before($book['synopsis'], "\n\n") }} <a href="{{ lroute('books.show', $book['slug']) }}" class="link-arrow">{{ __('Leer más') }} →</a></p>
                            <div class="buy">
                                @forelse ($book['amazon'] as $store => $url)
                                    <a href="{{ $url }}" class="btn btn--amazon btn--small" target="_blank" rel="noopener sponsored">Amazon.{{ $store }}</a>
                                @empty
                                    <span class="buy__soon">{{ __('Próximamente en Amazon') }}</span>
                                @endforelse
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            @endif
        </div>
    </section>
@endsection
