@extends('legal.layout', ['title' => 'Política de privacidad'])
@php $l = config('editorial.legal'); @endphp
@section('legal')
<h2>Responsable del tratamiento</h2>
<p>{{ $l['owner'] }} ({{ $l['nif'] }}), {{ $l['address'] }}. Contacto: {{ config('editorial.email') }}.</p>
<h2>Qué datos tratamos</h2>
<p>Este sitio no dispone de formularios ni registro de usuarios. Solo trataremos los datos que nos facilites voluntariamente al escribirnos por correo electrónico o redes sociales, con la finalidad de responder a tu consulta.</p>
<h2>Legitimación y conservación</h2>
<p>La base legal es tu consentimiento al contactarnos. Conservaremos los datos el tiempo necesario para atender tu solicitud y no se cederán a terceros salvo obligación legal.</p>
<h2>Tus derechos</h2>
<p>Puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad escribiendo a {{ config('editorial.email') }}. También puedes reclamar ante la Agencia Española de Protección de Datos (www.aepd.es).</p>
@endsection
