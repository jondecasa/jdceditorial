@extends('legal.layout', ['title' => 'Aviso legal'])
@php $l = config('editorial.legal'); @endphp
@section('legal')
<p>En cumplimiento de la Ley 34/2002, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de los datos del titular de este sitio web:</p>
<ul>
    <li><strong>Titular:</strong> {{ $l['owner'] }}</li>
    <li><strong>NIF:</strong> {{ $l['nif'] }}</li>
    <li><strong>Domicilio:</strong> {{ $l['address'] }}</li>
    <li><strong>Correo electrónico:</strong> {{ config('editorial.email') }}</li>
    <li><strong>Sitio web:</strong> {{ $l['domain'] }}</li>
</ul>
<h2>Objeto</h2>
<p>Este sitio web tiene carácter informativo y da a conocer los libros publicados por {{ config('editorial.name') }}. La venta de los libros se realiza a través de Amazon, que actúa como vendedor y se rige por sus propias condiciones.</p>
<h2>Propiedad intelectual</h2>
<p>Los textos, ilustraciones, portadas, logotipos y demás contenidos de este sitio son propiedad de {{ config('editorial.name') }} o de sus autores. Queda prohibida su reproducción sin autorización expresa.</p>
<h2>Responsabilidad</h2>
<p>{{ config('editorial.name') }} no se hace responsable del contenido de los sitios web de terceros enlazados desde esta página.</p>
@endsection
