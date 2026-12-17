@extends('layouts.app', ['title' => $book['title'].($book['subtitle'] ? ': '.$book['subtitle'] : ''), 'description' => \Illuminate\Support\Str::limit($book['synopsis'], 155)])

@section('content')
    <section class="book-detail">
        <div class="container book-detail__grid">
            <div class="book-detail__cover">
                <x-book-cover :book="$book" size="xl" />
            </div>
            <div class="book-detail__info">
                @if ($book['series_title'])
                    <p class="kicker"><a href="{{ lroute('series.show', $book['series_slug']) }}">{{ $book['series_title'] }}</a>@if ($book['number'] && $book['series_type'] === 'saga') · {{ __('Volumen') }} {{ $book['number'] }}@endif</p>
                @endif
                <h1>{{ $book['title'] }}</h1>
                @if ($book['subtitle'])<p class="book-detail__subtitle">{{ $book['subtitle'] }}</p>@endif
                <span class="badge badge--{{ $book['status'] }} badge--inline">{{ $book['status_label'] }}@if ($book['release']) · {{ $book['release'] }}@endif</span>

                <div class="prose">
                    @foreach (preg_split("/\n\s*\n/", $book['synopsis']) as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>

                <div class="buy">
                    @forelse ($book['amazon'] as $store => $url)
                        <a href="{{ $url }}" class="btn btn--amazon" target="_blank" rel="noopener sponsored">{{ __('Comprar en') }} Amazon.{{ $store }}</a>
                    @empty
                        <p class="buy__soon">{{ __('Aún no está a la venta.') }} <a href="https://instagram.com/{{ config('editorial.instagram') }}" target="_blank" rel="noopener">{{ __('Síguenos') }}</a> {{ __('para enterarte del lanzamiento.') }}</p>
                    @endforelse
                </div>

                <dl class="specs">
                    @if ($book['formats'])<div><dt>{{ __('Formatos') }}</dt><dd>{{ implode(' · ', $book['formats']) }}</dd></div>@endif
                    @if ($book['languages'])<div><dt>{{ __('Idioma') }}</dt><dd>{{ implode(' · ', $book['languages']) }}</dd></div>@endif
                    @if ($book['pages'])<div><dt>{{ __('Páginas') }}</dt><dd>{{ $book['pages'] }}</dd></div>@endif
                    @if ($book['age'])<div><dt>{{ __('Edad') }}</dt><dd>{{ $book['age'] }}</dd></div>@endif
                </dl>
            </div>
        </div>
    </section>

    @if ($siblings->count() > 1)
        <section class="section section--paper section--tight">
            <div class="container">
                <div class="section__head"><p class="kicker">{{ $book['series_type'] === 'saga' ? __('Orden de lectura') : __('Más de la colección') }}</p><h2>{{ $book['series_title'] }}</h2></div>
                <div class="book-grid">
                    @foreach ($siblings as $sibling)
                        <x-book-card :book="$sibling" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
