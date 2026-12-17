@extends('layouts.app', ['title' => __('Marca'), 'description' => __('Guía de identidad visual de JDCEditorial.')])

@section('content')
    <section class="page-head">
        <div class="container">
            <p class="kicker">{{ __('Identidad visual') }}</p>
            <h1>{{ __('Guía de marca') }}</h1>
            <p class="lead">{{ __('Una plumilla dorada sobre tinta: cada historia empieza con un trazo.') }}</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container">
            <h2 class="brand-h">{{ __('Logotipo') }}</h2>
            <div class="brand-grid">
                <figure class="brand-tile"><x-logo /><figcaption>{{ __('Horizontal') }} · <a href="{{ asset('brand/logo-horizontal.svg') }}" download>SVG</a></figcaption></figure>
                <figure class="brand-tile brand-tile--dark"><x-logo theme="light" /><figcaption>{{ __('Horizontal negativo') }} · <a href="{{ asset('brand/logo-horizontal-claro.svg') }}" download>SVG</a></figcaption></figure>
                <figure class="brand-tile"><x-logo variant="vertical" class="logo--vertical" /><figcaption>{{ __('Vertical') }} · <a href="{{ asset('brand/logo-vertical.svg') }}" download>SVG</a></figcaption></figure>
                <figure class="brand-tile brand-tile--dark"><x-logo variant="vertical" theme="light" class="logo--vertical" /><figcaption>{{ __('Vertical negativo') }} · <a href="{{ asset('brand/logo-vertical-claro.svg') }}" download>SVG</a></figcaption></figure>
                <figure class="brand-tile"><x-logo variant="symbol" class="logo--symbol" /><figcaption>{{ __('Isotipo') }} · <a href="{{ asset('brand/isotipo.svg') }}" download>SVG</a></figcaption></figure>
                <figure class="brand-tile brand-tile--gold"><img src="{{ asset('brand/favicon.svg') }}" alt="Favicon" class="logo--symbol"><figcaption>{{ __('Icono / avatar') }} · <a href="{{ asset('brand/favicon.svg') }}" download>SVG</a></figcaption></figure>
            </div>
            <p class="note">{{ __('El isotipo funciona solo como sello: en lomos de libro, favicon y avatar de redes. Respeta un margen libre alrededor equivalente a un cuarto de su anchura y no lo uses por debajo de 16 px.') }}</p>

            <h2 class="brand-h">{{ __('Color') }}</h2>
            <div class="swatches">
                @foreach (config('editorial.colors') as $c)
                    <div class="swatch">
                        <span class="swatch__chip" style="background: {{ $c['hex'] }}"></span>
                        <strong>{{ __($c['name']) }}</strong>
                        <code>{{ $c['hex'] }}</code>
                        <p>{{ __($c['use']) }}</p>
                    </div>
                @endforeach
            </div>

            <h2 class="brand-h">{{ __('Tipografía') }}</h2>
            <div class="type-specimens">
                <div class="type-specimen">
                    <p class="type-specimen__label">{{ __('Titulares') }} · Playfair Display</p>
                    <p class="type-specimen__display">{!! __('Historias que se <em>quedan</em> contigo') !!}</p>
                </div>
                <div class="type-specimen">
                    <p class="type-specimen__label">{{ __('Texto') }} · Inter</p>
                    <p>{{ __('Clara y legible en pantalla y en pequeño. Se usa para párrafos, botones, menús y datos técnicos de cada libro.') }}</p>
                    <p class="kicker">{{ __('Etiquetas en mayúsculas espaciadas') }}</p>
                </div>
            </div>

            <h2 class="brand-h">{{ __('Voz') }}</h2>
            <div class="features">
                <div class="feature"><h3>{{ __('Cercana') }}</h3><p>{{ __('Hablamos de tú al lector, sin solemnidad.') }}</p></div>
                <div class="feature"><h3>{{ __('Evocadora') }}</h3><p>{{ __('Frases cortas que abren preguntas y despiertan curiosidad.') }}</p></div>
                <div class="feature"><h3>{{ __('Honesta') }}</h3><p>{{ __('Prometemos solo lo que el libro cumple.') }}</p></div>
            </div>
        </div>
    </section>
@endsection
