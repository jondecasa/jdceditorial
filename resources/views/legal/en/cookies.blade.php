@extends('legal.layout', ['title' => 'Cookie policy'])
@section('legal')
<p>This website only uses technical cookies, which are necessary for it to work securely. We do not use analytics or advertising cookies.</p>
<table>
    <thead><tr><th>Cookie</th><th>Purpose</th><th>Duration</th></tr></thead>
    <tbody>
        <tr><td>{{ config('session.cookie') }}</td><td>Keeps your browsing session</td><td>{{ config('session.lifetime') }} minutes</td></tr>
        <tr><td>XSRF-TOKEN</td><td>Security: protection against cross-site request forgery</td><td>{{ config('session.lifetime') }} minutes</td></tr>
    </tbody>
</table>
<p>On the contact page, the form is protected by Google reCAPTCHA v3, which may set Google's own cookies (for example _GRECAPTCHA) needed to detect automated submissions. It is only loaded on that page. More information in <a href="https://policies.google.com/technologies/cookies" target="_blank" rel="noopener">Google's cookie policy</a>.</p>
<p>When you follow links to Amazon you leave this site; those services apply their own cookie policies. Fonts are loaded from Bunny Fonts, a European service that does not use cookies.</p>
<p>If non-technical cookies are ever added, we will ask for your consent first.</p>
@endsection
