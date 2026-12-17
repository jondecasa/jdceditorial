<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Formulario de contacto con captcha propio (sin servicios externos):
 * una suma sencilla guardada en sesión, un campo trampa invisible para bots
 * y un tiempo mínimo de relleno. Los mensajes se guardan siempre en
 * storage/app/private/contacto.jsonl y, si hay correo configurado, se envían
 * a config('editorial.email').
 */
class ContactController extends Controller
{
    public function show(Request $request)
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);
        $request->session()->put('contact_captcha', ['answer' => $a + $b, 'at' => time()]);

        return view('pages.contact', ['captcha' => "$a + $b"]);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'captcha' => ['required', 'integer'],
            'privacy' => ['accepted'],
        ], [
            'required' => __('Este campo es obligatorio.'),
            'email' => __('Escribe un correo electrónico válido.'),
            'min' => __('El mensaje es demasiado corto.'),
            'max' => __('El texto es demasiado largo.'),
            'integer' => __('Escribe solo el número.'),
            'accepted' => __('Debes aceptar la política de privacidad.'),
        ], [
            'name' => __('nombre'),
            'email' => __('correo electrónico'),
            'subject' => __('asunto'),
            'message' => __('mensaje'),
            'captcha' => __('verificación'),
            'privacy' => __('política de privacidad'),
        ]);

        $captcha = $request->session()->pull('contact_captcha');
        $tooFast = ! $captcha || time() - $captcha['at'] < 3;
        $isBot = filled($request->input('website'));

        if (! $captcha || (int) $data['captcha'] !== $captcha['answer']) {
            throw ValidationException::withMessages(['captcha' => __('La suma no es correcta. Inténtalo de nuevo.')]);
        }

        if (! $isBot && ! $tooFast) {
            $entry = [
                'date' => now()->toIso8601String(),
                'locale' => app()->getLocale(),
                'name' => $data['name'],
                'email' => $data['email'],
                'subject' => $data['subject'] ?? '',
                'message' => $data['message'],
            ];
            Storage::disk('local')->append('contacto.jsonl', json_encode($entry, JSON_UNESCAPED_UNICODE));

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
        }

        return redirect()->to(lroute('contact'))->with('contact_sent', true);
    }
}
