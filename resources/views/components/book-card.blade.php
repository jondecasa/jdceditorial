@props(['book'])
<article class="book-card">
    <a href="{{ lroute('books.show', $book['slug']) }}" class="book-card__link">
        <div class="book-card__cover">
            <x-book-cover :book="$book" />
            @if ($book['status'] !== 'disponible')<span class="badge badge--{{ $book['status'] }}">{{ $book['status_label'] }}</span>@endif
        </div>
        @if ($book['series_title'])
            <p class="book-card__series">{{ $book['series_title'] }}@if ($book['number'] && $book['series_type'] === 'saga') · {{ __('Vol.') }} {{ $book['number'] }}@elseif ($book['age']) · {{ $book['age'] }}@endif</p>
        @endif
        <h3 class="book-card__title">{{ $book['title'] }}</h3>
        @if ($book['subtitle'])<p class="book-card__subtitle">{{ $book['subtitle'] }}</p>@endif
    </a>
</article>
