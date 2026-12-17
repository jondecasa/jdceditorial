@extends('layouts.app', ['title' => __('Contacto')])

@section('content')
    <section class="page-head">
        <div class="container">
            <p class="kicker">{{ __('Contacto') }}</p>
            <h1>{{ __('Hablemos') }}</h1>
            <p class="lead">{{ __('Lectores, librerías, colegios, prensa o futuros autores: nos encantará leerte.') }}</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container contact-cards">
            <a class="contact-card" href="mailto:{{ config('editorial.email') }}">
                <span class="feature__icon">✉</span>
                <h3>{{ __('Correo electrónico') }}</h3>
                <p>{{ config('editorial.email') }}</p>
            </a>
            <a class="contact-card" href="https://instagram.com/{{ config('editorial.instagram') }}" target="_blank" rel="noopener">
                <span class="feature__icon">◎</span>
                <h3>Instagram</h3>
                <p>{{ '@'.config('editorial.instagram') }}</p>
            </a>
        </div>
    </section>
@endsection
