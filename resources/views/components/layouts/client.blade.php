<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="robots" content="noindex, nofollow"/>

    <title>{{ __('Référence Pilates') }} | {{ $titlePage ?? 'Mon espace' }}</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('guest/img/favicon.png') }}"/>

    {{-- Icons --}}
    <link href="{{ asset('assets/admin/css/nucleo-svg.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('clients/assets/css/icons.css') }}"/>

    {{-- UI libs --}}
    <link rel="stylesheet" href="{{ asset('clients/assets/css/uikit.css') }}"/>
    <link rel="stylesheet" href="{{ asset('clients/assets/css/style.css') }}"/>

    {{-- App --}}
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Per-page head extras --}}
    @stack('head')
</head>

<body class="g-sidenav-show !font-sans antialiased">

<div id="wrapper" class="is-verticle">
    <x-includes.clients.navbar/>
    <div class="main_content bg-white">
        {{ $slot }}
        <x-includes.clients.footer/>
        <x-includes.clients.sidebar/>
    </div>
</div>

@livewireScripts

{{-- Core JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"></script>
<script src="{{ asset('clients/assets/js/uikit.js') }}"></script>
<script src="{{ asset('clients/assets/js/simplebar.js') }}"></script>
<script src="{{ asset('clients/assets/js/tippy.all.min.js') }}"></script>
<script src="{{ asset('clients/assets/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('clients/assets/js/custom.js') }}"></script>

{{-- Ion Icons --}}
<script type="module" src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.esm.js"></script>
<script nomodule      src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.js"></script>

{{-- Reload ion-icons after Livewire patches the DOM --}}
<script>
    function reloadIonIcons() {
        document.querySelectorAll('ion-icon').forEach(icon => {
            const name = icon.getAttribute('name');
            if (name) {
                icon.removeAttribute('name');
                requestAnimationFrame(() => icon.setAttribute('name', name));
            }
        });
    }
    document.addEventListener('livewire:updated', reloadIonIcons);
    document.addEventListener('livewire:load', () => {
        if (typeof Livewire !== 'undefined' && Livewire.hook) {
            Livewire.hook('message.processed', reloadIonIcons);
        }
    });
</script>

{{-- Per-page scripts (Stripe, charts, etc.) --}}
@stack('scripts')

</body>
</html>
