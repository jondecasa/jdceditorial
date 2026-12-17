@extends('layouts.app', ['title' => $title])

@section('content')
    <section class="page-head page-head--small">
        <div class="container"><p class="kicker">{{ __('Legal') }}</p><h1>{{ $title }}</h1></div>
    </section>
    <section class="section section--tight">
        <div class="container prose prose--legal">
            @yield('legal')
            <p class="note">{{ __('Última actualización') }}: {{ app()->getLocale() === 'en' ? date('m/d/Y') : date('d/m/Y') }}</p>
        </div>
    </section>
@endsection
