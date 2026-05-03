<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="robots" content="noindex, nofollow"/>

    <title>{{ __('Référence Pilates') }} | {{ $titlePage ?? 'Mon espace' }}</title>

    {{-- Favicons --}}
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('guest/img/favicon.png') }}"/>
    <link rel="icon" type="image/png"          href="{{ asset('guest/img/favicon.png') }}"/>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,400;0,600;0,700;0,800;0,900;1,700&display=swap" rel="stylesheet"/>

    {{-- Icons --}}
    <link href="{{ asset('assets/admin/css/nucleo-svg.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('clients/assets/css/icons.css') }}"/>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous" defer></script>

    {{-- UI libs --}}
    <link rel="stylesheet" href="https://unpkg.com/flowbite@1.5.1/dist/flowbite.min.css"/>
    <link rel="stylesheet" href="{{ asset('clients/assets/css/uikit.css') }}"/>
    <link rel="stylesheet" href="{{ asset('clients/assets/css/style.css') }}"/>

    {{-- Alpine --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
<script src="https://unpkg.com/flowbite@1.5.1/dist/flowbite.js"></script>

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
