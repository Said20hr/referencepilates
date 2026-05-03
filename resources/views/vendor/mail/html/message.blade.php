@component('mail::layout')
    {{ $slot }}

    @isset($subcopy)
        @slot('subcopy')
            {{ $subcopy }}
        @endslot
    @endisset
@endcomponent
