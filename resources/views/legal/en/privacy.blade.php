@extends('legal.layout', ['title' => 'Privacy policy'])
@php $l = config('editorial.legal'); @endphp
@section('legal')
<h2>Data controller</h2>
<p>{{ $l['owner'] }} ({{ $l['nif'] }}), {{ $l['address'] }}. Contact: {{ config('editorial.email') }}.</p>
<h2>What data we process</h2>
<p>This site has no user registration. We only process the data you choose to give us through the contact form (name, email address and message) or by email, solely in order to answer your enquiry.</p>
<p>To protect the form against automated submissions we use Google reCAPTCHA v3, a service by Google LLC that analyses technical browsing data (IP address, browser and device data) to tell people from bots. Google may process this data outside the European Economic Area. See <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google's privacy policy</a>.</p>
<h2>Legal basis and retention</h2>
<p>The legal basis is your consent when you contact us. We keep the data for as long as needed to deal with your request, and we do not share it with third parties unless required by law.</p>
<h2>Your rights</h2>
<p>You can exercise your rights of access, rectification, erasure, objection, restriction and portability by writing to {{ config('editorial.email') }}. You may also lodge a complaint with the Spanish Data Protection Agency (www.aepd.es).</p>
@endsection
