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
        <div class="container contact-layout">
            @if (session('contact_sent'))
                <div class="form-notice" role="status">
                    <h2>{{ __('¡Gracias por escribirnos!') }}</h2>
                    <p>{{ __('Hemos recibido tu mensaje y te responderemos lo antes posible.') }}</p>
                    <a href="{{ lroute('home') }}" class="btn">{{ __('Volver al inicio') }}</a>
                </div>
            @else
                <form method="POST" action="{{ lroute('contact.send') }}" class="contact-form" novalidate>
                    @csrf
                    <div class="form-row">
                        <label class="field">
                            <span>{{ __('Nombre') }}</span>
                            <input type="text" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name">
                            @error('name')<small class="field__error">{{ $message }}</small>@enderror
                        </label>
                        <label class="field">
                            <span>{{ __('Correo electrónico') }}</span>
                            <input type="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email">
                            @error('email')<small class="field__error">{{ $message }}</small>@enderror
                        </label>
                    </div>
                    <label class="field">
                        <span>{{ __('Asunto') }} <em>({{ __('opcional') }})</em></span>
                        <input type="text" name="subject" value="{{ old('subject') }}" maxlength="150">
                        @error('subject')<small class="field__error">{{ $message }}</small>@enderror
                    </label>
                    <label class="field">
                        <span>{{ __('Mensaje') }}</span>
                        <textarea name="message" rows="7" required maxlength="5000">{{ old('message') }}</textarea>
                        @error('message')<small class="field__error">{{ $message }}</small>@enderror
                    </label>

                    {{-- Campo trampa: invisible para personas, los bots suelen rellenarlo --}}
                    <div class="field--hp" aria-hidden="true">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    @isset($recaptcha)
                        <input type="hidden" name="g-recaptcha-response" value="">
                    @else
                        <label class="field field--captcha">
                            <span>{{ __('Verificación: ¿cuánto es') }} <strong>{{ $captcha }}</strong>?</span>
                            <input type="number" name="captcha" required inputmode="numeric" autocomplete="off">
                            @error('captcha')<small class="field__error">{{ $message }}</small>@enderror
                        </label>
                    @endisset

                    <label class="field--check">
                        <input type="checkbox" name="privacy" value="1" @checked(old('privacy')) required>
                        <span>{{ __('He leído y acepto la') }} <a href="{{ lroute('legal.privacy') }}" target="_blank">{{ __('política de privacidad') }}</a>.</span>
                    </label>
                    @error('privacy')<small class="field__error">{{ $message }}</small>@enderror

                    @error('recaptcha')<p class="field__error">{{ $message }}</p>@enderror
                    <button type="submit" class="btn">{{ __('Enviar mensaje') }}</button>
                    @isset($recaptcha)
                        <p class="recaptcha-note">{{ __('Este sitio está protegido por reCAPTCHA y se aplican la') }} <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">{{ __('Política de privacidad') }}</a> {{ __('y los') }} <a href="https://policies.google.com/terms" target="_blank" rel="noopener">{{ __('Términos del servicio') }}</a> {{ __('de Google.') }}</p>
                    @endisset
                </form>
            @endif

            <aside class="contact-aside">
                <h3>{{ __('¿Prefieres el correo?') }}</h3>
                <p><a href="mailto:{{ config('editorial.email') }}">{{ config('editorial.email') }}</a></p>
                <p class="contact-aside__note">{{ __('Solemos responder en uno o dos días laborables.') }}</p>
            </aside>
        </div>
    </section>
@endsection

@isset($recaptcha)
    @push('scripts')
        <script src="https://www.google.com/recaptcha/api.js?render={{ $recaptcha }}&hl={{ app()->getLocale() }}" async defer></script>
        <script>
            document.querySelector('.contact-form')?.addEventListener('submit', function (e) {
                const form = this;
                if (form.dataset.ready) return;
                e.preventDefault();
                const button = form.querySelector('button[type=submit]');
                button.disabled = true;
                const send = () => grecaptcha.ready(() => grecaptcha.execute(@json($recaptcha), { action: 'contact' }).then((token) => {
                    form.querySelector('[name="g-recaptcha-response"]').value = token;
                    form.dataset.ready = '1';
                    form.submit();
                }));
                if (window.grecaptcha) send(); else window.addEventListener('load', send, { once: true });
            });
        </script>
    @endpush
@endisset
