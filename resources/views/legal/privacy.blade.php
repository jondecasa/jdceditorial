@extends('legal.layout', ['title' => 'Política de privacidad'])
@php $l = config('editorial.legal'); @endphp
@section('legal')
<h2>Responsable del tratamiento</h2>
<p>{{ $l['owner'] }} ({{ $l['nif'] }}), {{ $l['address'] }}. Contacto: {{ config('editorial.email') }}.</p>
<h2>Qué datos tratamos</h2>
<p>Este sitio no tiene registro de usuarios. Solo tratamos los datos que nos facilites voluntariamente a través del formulario de contacto (nombre, correo electrónico y mensaje) o al escribirnos por correo electrónico, con la única finalidad de responder a tu consulta.</p>
<p>Para proteger el formulario frente a envíos automáticos utilizamos Google reCAPTCHA v3, un servicio de Google LLC que analiza datos técnicos de tu navegación (dirección IP, datos del navegador y del dispositivo) para distinguir personas de robots. Google puede tratar estos datos fuera del Espacio Económico Europeo. Consulta la <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">política de privacidad de Google</a>.</p>
<h2>Legitimación y conservación</h2>
<p>La base legal es tu consentimiento al contactarnos. Conservaremos los datos el tiempo necesario para atender tu solicitud y no se cederán a terceros salvo obligación legal.</p>
<h2>Tus derechos</h2>
<p>Puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad escribiendo a {{ config('editorial.email') }}. También puedes reclamar ante la Agencia Española de Protección de Datos (www.aepd.es).</p>
@endsection
