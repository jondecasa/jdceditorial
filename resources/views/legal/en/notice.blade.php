@extends('legal.layout', ['title' => 'Legal notice'])
@php $l = config('editorial.legal'); @endphp
@section('legal')
<p>In accordance with Spanish Law 34/2002 on Information Society Services and Electronic Commerce (LSSI-CE), the following are the details of the owner of this website:</p>
<ul>
    <li><strong>Owner:</strong> {{ $l['owner'] }}</li>
    <li><strong>Tax ID (NIF):</strong> {{ $l['nif'] }}</li>
    <li><strong>Address:</strong> {{ $l['address'] }}</li>
    <li><strong>Email:</strong> {{ config('editorial.email') }}</li>
    <li><strong>Website:</strong> {{ $l['domain'] }}</li>
</ul>
<h2>Purpose</h2>
<p>This website is for information purposes and presents the books published by {{ config('editorial.name') }}. The books are sold through Amazon, which acts as the seller and is governed by its own terms and conditions.</p>
<h2>Intellectual property</h2>
<p>The texts, illustrations, covers, logos and other content on this site are the property of {{ config('editorial.name') }} or of their authors. Reproduction without express permission is prohibited.</p>
<h2>Liability</h2>
<p>{{ config('editorial.name') }} is not responsible for the content of third-party websites linked from this page.</p>
<p>This English version is provided for convenience. In case of discrepancy, the Spanish version prevails.</p>
@endsection
