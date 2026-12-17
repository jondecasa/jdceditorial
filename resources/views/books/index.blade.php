@extends('layouts.app', ['title' => __('Catálogo'), 'description' => __('Todos los libros de JDCEditorial en papel y Kindle.')])

@section('content')
    <section class="page-head">
        <div class="container">
            <p class="kicker">{{ __('Catálogo') }}</p>
            <h1>{{ __('Nuestros libros') }}</h1>
            <p class="lead">{{ __('Todos los títulos de JDCEditorial, publicados y en camino.') }}</p>
        </div>
    </section>

    @foreach ($series as $s)
        <section class="section section--tight">
            <div class="container">
                <div class="section__head section__head--row">
                    <div>
                        <p class="kicker">{{ $s['is_saga'] ? __('Saga') : __('Colección') }} · {{ $s['status_label'] }}</p>
                        <h2>{{ $s['title'] }}</h2>
                    </div>
                    <a href="{{ lroute('series.show', $s['slug']) }}" class="link-arrow">{{ $s['is_saga'] ? __('Conocer la saga') : __('Conocer la colección') }} →</a>
                </div>
                <div class="book-grid">
                    @foreach ($books->where('series', $s['key']) as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    @php $standalone = $books->whereNull('series'); @endphp
    @if ($standalone->isNotEmpty())
        <section class="section section--tight">
            <div class="container">
                <div class="section__head"><p class="kicker">{{ __('Autoconclusivos') }}</p><h2>{{ __('Otros libros') }}</h2></div>
                <div class="book-grid">
                    @foreach ($standalone as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
