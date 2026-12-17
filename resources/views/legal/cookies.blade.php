@extends('legal.layout', ['title' => 'Política de cookies'])
@section('legal')
<p>Este sitio web utiliza únicamente cookies técnicas, necesarias para su funcionamiento y seguridad. No utilizamos cookies de análisis ni de publicidad.</p>
<table>
    <thead><tr><th>Cookie</th><th>Finalidad</th><th>Duración</th></tr></thead>
    <tbody>
        <tr><td>{{ config('session.cookie') }}</td><td>Mantener la sesión de navegación</td><td>{{ config('session.lifetime') }} minutos</td></tr>
        <tr><td>XSRF-TOKEN</td><td>Seguridad: protección frente a falsificación de peticiones</td><td>{{ config('session.lifetime') }} minutos</td></tr>
    </tbody>
</table>
<p>Al pulsar en enlaces a Amazon o Instagram saldrás de este sitio; esos servicios aplican sus propias políticas de cookies. Las tipografías se cargan desde Bunny Fonts, un servicio europeo que no utiliza cookies.</p>
<p>Si en el futuro se incorporan cookies no técnicas, se solicitará tu consentimiento previo.</p>
@endsection
