<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Formulario de contacto protegido con Google reCAPTCHA v3 (claves en
 * RECAPTCHA_SITE_KEY / RECAPTCHA_SECRET_KEY). Sin claves (p. ej. en local)
 * se usa un captcha de suma guardado en sesión. Siempre hay además un campo
 * trampa invisible y un tiempo mínimo de relleno.
 *
 * Los mensajes se guardan en storage/app/private/contacto.jsonl y, si hay
 * correo configurado, se envían a config('editorial.email').
 */
class ContactController extends Controller
{
    public function show(Request $request)
    {
        $request->session()->put('contact_form_at', time());

        if ($this->usesRecaptcha()) {
            return view('pages.contact', ['recaptcha' => config('services.recaptcha.site_key')]);
        }

        $a = random_int(2, 9);
        $b = random_int(1, 9);
        $request->session()->put('contact_captcha', $a + $b);

        return view('pages.contact', ['captcha' => "$a + $b"]);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'privacy' => ['accepted'],
        ], [
            'required' => __('Este campo es obligatorio.'),
            'email' => __('Escribe un correo electrónico válido.'),
            'min' => __('El mensaje es demasiado corto.'),
            'max' => __('El texto es demasiado largo.'),
            'accepted' => __('Debes aceptar la política de privacidad.'),
        ]);

        $this->checkHuman($request);

        $startedAt = $request->session()->pull('contact_form_at');
        $tooFast = ! $startedAt || time() - $startedAt < 3;
        $isBot = filled($request->input('website'));

        if (! $isBot && ! $tooFast) {
            $this->deliver([
                'date' => now()->toIso8601String(),
                'locale' => app()->getLocale(),
                'name' => $data['name'],
                'email' => $data['email'],
                'subject' => $data['subject'] ?? '',
                'message' => $data['message'],
            ]);
        }

        return redirect()->to(lroute('contact'))->with('contact_sent', true);
    }

    private function usesRecaptcha(): bool
    {
        return filled(config('services.recaptcha.site_key')) && filled(config('services.recaptcha.secret_key'));
    }

    private function checkHuman(Request $request): void
    {
        if (! $this->usesRecaptcha()) {
            $expected = $request->session()->pull('contact_captcha');
            if (! $expected || (int) $request->input('captcha') !== $expected) {
                throw ValidationException::withMessages(['captcha' => __('La suma no es correcta. Inténtalo de nuevo.')]);
            }

            return;
        }

        $fail = ValidationException::withMessages([
            'recaptcha' => __('No hemos podido comprobar que no eres un robot. Vuelve a intentarlo o escríbenos por correo.'),
        ]);

        $token = (string) $request->input('g-recaptcha-response');
        if ($token === '') {
            throw $fail;
        }

        try {
            $result = Http::asForm()->timeout(8)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $token,
            ])->json();
        } catch (\Throwable $e) {
            Log::warning('Contacto: reCAPTCHA no responde', ['error' => $e->getMessage()]);
            throw $fail;
        }

        $ok = ($result['success'] ?? false)
            && ($result['action'] ?? '') === 'contact'
            && ($result['score'] ?? 0) >= config('services.recaptcha.min_score');

        if (! $ok) {
            Log::info('Contacto: reCAPTCHA rechazado', [
                'score' => $result['score'] ?? null,
                'errors' => $result['error-codes'] ?? [],
            ]);
            throw $fail;
        }
    }

    private function deliver(array $entry): void
    {
        Storage::disk('local')->append('contacto.jsonl', json_encode($entry, JSON_UNESCAPED_UNICODE));

        // Se envía después de responder al visitante: si el SMTP tarda, la web no se queda esperando.
        dispatch(function () use ($entry) {
            try {
                Mail::raw(
                    "Nombre: {$entry['name']}\nCorreo: {$entry['email']}\nIdioma: {$entry['locale']}\n\n{$entry['message']}",
                    fn ($m) => $m->to(config('editorial.email'))
                        ->replyTo($entry['email'], $entry['name'])
                        ->subject('[Web] '.($entry['subject'] ?: 'Mensaje de '.$entry['name']))
                );
            } catch (\Throwable $e) {
                Log::warning('Contacto: no se pudo enviar el correo', ['error' => $e->getMessage()]);
            }
        })->afterResponse();
    }
}
