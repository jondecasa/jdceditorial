@extends('layouts.app', ['title' => __('La editorial')])

@section('content')
    <section class="page-head">
        <div class="container">
            <p class="kicker">{{ __('La editorial') }}</p>
            <h1>{{ __('Detrás de cada libro') }}</h1>
            <p class="lead">{{ __('JDCEditorial es un sello independiente nacido para contar historias con calma, cuidado y ambición.') }}</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container about">
            <div class="prose">
                <h2>{{ __('Nuestra historia') }}</h2>
                <p>{{ __('Empezamos con una idea sencilla: hacer los libros que nos gustaría encontrar en una estantería. Historias con personajes que se recuerdan, mundos con reglas propias y un diseño a la altura de lo que cuentan.') }}</p>
                <p>{{ __('Publicamos a través de Amazon KDP, lo que nos permite llegar a lectores de todo el mundo en tapa blanda y en formato Kindle, manteniendo el control creativo de principio a fin.') }}</p>
                <h2>{{ __('Lo que viene') }}</h2>
                <p>{{ __('Nuestro primer proyecto es una trilogía que pronto presentaremos. Detrás vendrán más sagas y libros autoconclusivos: este catálogo acaba de empezar.') }}</p>
            </div>
            <aside class="about__card">
                <x-logo variant="vertical" />
                <p>{{ __(config('editorial.tagline')) }}.</p>
                <a href="{{ lroute('contact') }}" class="btn">{{ __('Contacta con nosotros') }}</a>
            </aside>
        </div>
    </section>
@endsection
