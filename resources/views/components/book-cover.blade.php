@props(['book', 'size' => 'md'])
@if ($book['cover'] && is_file(public_path($book['cover'])))
    <img src="{{ asset($book['cover']) }}?v={{ @filemtime(public_path($book['cover'])) }}" alt="{{ __('Portada de :title', ['title' => $book['title']]) }}" {{ $attributes->merge(['class' => "cover cover--$size"]) }}@if (!empty($book['aspect'])) style="aspect-ratio: {{ $book['aspect'] }}"@endif loading="lazy">
@else
    {{-- Portada provisional generada mientras no exista la definitiva --}}
    <div {{ $attributes->merge(['class' => "cover cover--$size cover--placeholder"]) }} style="--accent: {{ $book['accent'] ?? '#7A2E3A' }}" role="img" aria-label="{{ __('Portada provisional de :title', ['title' => $book['title']]) }}">
        <span class="cover__series">{{ $book['series_title'] ?? 'JDCEditorial' }}</span>
        <span class="cover__title">{{ $book['title'] }}</span>
        @if ($book['subtitle'])<span class="cover__subtitle">{{ $book['subtitle'] }}</span>@endif
        <x-logo variant="symbol" theme="light" class="cover__logo" />
    </div>
@endif
