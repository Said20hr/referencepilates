@component('mail::layout')
{{-- Header --}}
@slot('header')
@component('mail::header', ['url' => config('app.url')])
{{ config('app.name') }}
@endcomponent
@endslot

{{-- Body --}}
{{ $slot }}

{{-- Subcopy --}}
@isset($subcopy)
@slot('subcopy')
@component('mail::subcopy')
{{ $subcopy }}
@endcomponent
@endslot
@endisset

{{-- Footer --}}
@slot('footer')
@component('mail::footer')
<p>Pour ne plus recevoir ces e-mails, vous pouvez vous <a href="#">désinscrire</a> à tout moment.</p>
<p>© {{ date('Y') }} {{ config('app.name') }}. @lang('Tous droits réservés.')</p>
@endcomponent
@endslot
@endcomponent
