@props(['variant' => 'horizontal', 'theme' => 'dark'])
@php
    // theme "dark" = logotipo en tinta (para fondos claros); "light" = en papel (para fondos oscuros)
    $ink = $theme === 'light' ? '#F7F1E5' : '#14213D';
@endphp
@if ($variant === 'symbol')
<svg {{ $attributes->merge(['class' => 'logo']) }} viewBox="0 0 120 120" role="img" aria-label="JDCEditorial">
@elseif ($variant === 'vertical')
<svg {{ $attributes->merge(['class' => 'logo']) }} viewBox="0 0 260 250" role="img" aria-label="JDCEditorial"><g transform="translate(70 4)">
@else
<svg {{ $attributes->merge(['class' => 'logo']) }} viewBox="0 0 430 120" role="img" aria-label="JDCEditorial">
@endif
@if ($variant === 'horizontal')
    <g transform="translate(8 12) scale(.8)"><rect width="120" height="120" rx="26" fill="{{ $ink }}"/><path d="M60 16L86 56Q86 80 60 106Q34 80 34 56Z" fill="#C8963E"/><path d="M60 64V106" stroke="{{ $ink }}" stroke-width="4"/><circle cx="60" cy="60" r="7" fill="{{ $ink }}"/></g>
@else
    <g><rect width="120" height="120" rx="26" fill="{{ $ink }}"/><path d="M60 16L86 56Q86 80 60 106Q34 80 34 56Z" fill="#C8963E"/><path d="M60 64V106" stroke="{{ $ink }}" stroke-width="4"/><circle cx="60" cy="60" r="7" fill="{{ $ink }}"/></g>
@endif
@if ($variant === 'vertical')
    </g>
    <text x="130" y="190" font-size="58" letter-spacing="4" text-anchor="middle" fill="{{ $ink }}" font-family="'Playfair Display', Georgia, serif" font-weight="700">JDC</text>
    <text x="132" y="226" font-size="16" letter-spacing="8" text-anchor="middle" fill="#C8963E" font-family="Inter, Arial, sans-serif" font-weight="600">EDITORIAL</text>
@elseif ($variant === 'horizontal')
    <text x="134" y="74" font-size="60" letter-spacing="3" fill="{{ $ink }}" font-family="'Playfair Display', Georgia, serif" font-weight="700">JDC</text>
    <rect x="138" y="86" width="26" height="2.5" fill="#C8963E"/>
    <text x="172" y="94" font-size="16" letter-spacing="7.5" fill="#C8963E" font-family="Inter, Arial, sans-serif" font-weight="600">EDITORIAL</text>
@endif
</svg>
