@extends('layouts.app', ['title' => $book['title'].($book['subtitle'] ? ': '.$book['subtitle'] : ''), 'description' => \Illuminate\Support\Str::limit($book['synopsis'], 155)])

@section('content')
    <section class="book-detail">
        <div class="container book-detail__grid">
            <div class="book-detail__cover">
                @if ($book['back'])
                    <div class="gallery" data-gallery>
                        <div class="gallery__main">
                            <button type="button" class="gallery__zoom" data-gallery-zoom aria-label="{{ __('Ampliar imagen') }}">
                                <x-book-cover :book="$book" size="xl" data-gallery-main />
                                <span class="gallery__hint" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21M10.5 7.5v6M7.5 10.5h6"/></svg>{{ __('Ampliar') }}</span>
                            </button>
                        </div>
                        <div class="gallery__thumbs" role="tablist" aria-label="{{ __('Imágenes del libro') }}">
                            <button type="button" class="gallery__thumb is-active" data-zoom="{{ zoom_asset($book['cover']) }}" data-src="{{ asset($book['cover']) }}?v={{ @filemtime(public_path($book['cover'])) }}" data-alt="{{ __('Portada de :title', ['title' => $book['title']]) }}" aria-label="{{ __('Portada') }}">
                                <img src="{{ asset($book['cover']) }}?v={{ @filemtime(public_path($book['cover'])) }}" alt="" loading="lazy" @if (!empty($book['aspect'])) style="aspect-ratio: {{ $book['aspect'] }}"@endif>
                            </button>
                            <button type="button" class="gallery__thumb" data-zoom="{{ zoom_asset($book['back']) }}" data-src="{{ asset($book['back']) }}?v={{ @filemtime(public_path($book['back'])) }}" data-alt="{{ __('Contraportada de :title', ['title' => $book['title']]) }}" aria-label="{{ __('Contraportada') }}">
                                <img src="{{ asset($book['back']) }}?v={{ @filemtime(public_path($book['back'])) }}" alt="" loading="lazy" @if (!empty($book['aspect'])) style="aspect-ratio: {{ $book['aspect'] }}"@endif>
                            </button>
                            @foreach ($book['interior'] as $photo)
                                <button type="button" class="gallery__thumb gallery__thumb--wide" data-wide data-zoom="{{ zoom_asset($photo) }}" data-src="{{ asset($photo) }}?v={{ @filemtime(public_path($photo)) }}" data-alt="{{ __('Páginas interiores de :title', ['title' => $book['title']]) }} ({{ $loop->iteration }})" aria-label="{{ __('Interior') }} {{ $loop->iteration }}">
                                    <img src="{{ asset($photo) }}?v={{ @filemtime(public_path($photo)) }}" alt="" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    </div>
                @else
                    <x-book-cover :book="$book" size="xl" />
                @endif
            </div>
            <div class="book-detail__info">
                @if ($book['series_title'])
                    <p class="kicker"><a href="{{ lroute('series.show', $book['series_slug']) }}">{{ $book['series_title'] }}</a>@if ($book['number'] && $book['series_type'] === 'saga') · {{ __('Volumen') }} {{ $book['number'] }}@endif</p>
                @endif
                <h1>{{ $book['title'] }}</h1>
                @if ($book['subtitle'])<p class="book-detail__subtitle">{{ $book['subtitle'] }}</p>@endif
                @if ($book['status'] !== 'disponible')<span class="badge badge--{{ $book['status'] }} badge--inline">{{ $book['status_label'] }}@if ($book['release']) · {{ $book['release'] }}@endif</span>@endif

                <div class="prose">
                    @foreach (preg_split("/\n\s*\n/", $book['synopsis']) as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>

                <div class="buy">
                    @forelse ($book['amazon'] as $store => $url)
                        <a href="{{ $url }}" class="btn btn--amazon" target="_blank" rel="noopener sponsored">{{ __('Comprar en') }} Amazon.{{ $store }}</a>
                    @empty
                        <p class="buy__soon">{{ __('Aún no está a la venta.') }} <a href="{{ lroute('contact') }}">{{ __('Escríbenos') }}</a> {{ __('y te avisamos cuando salga.') }}</p>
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

@if ($book['back'])
    @push('scripts')
        <dialog class="zoom" data-zoom-dialog aria-label="{{ __('Imagen ampliada') }}">
            <div class="zoom__bar">
                <button type="button" data-zoom-out aria-label="{{ __('Reducir') }}">−</button>
                <button type="button" data-zoom-in aria-label="{{ __('Aumentar') }}">+</button>
                <button type="button" data-zoom-close aria-label="{{ __('Cerrar') }}">×</button>
            </div>
            <button type="button" class="zoom__nav zoom__nav--prev" data-zoom-prev aria-label="{{ __('Imagen anterior') }}">‹</button>
            <div class="zoom__stage" data-zoom-stage tabindex="0"><img alt="" draggable="false"></div>
            <button type="button" class="zoom__nav zoom__nav--next" data-zoom-next aria-label="{{ __('Imagen siguiente') }}">›</button>
        </dialog>
        <script src="{{ asset('js/gallery.js') }}?v={{ @filemtime(public_path('js/gallery.js')) }}"></script>
    @endpush
@endif
