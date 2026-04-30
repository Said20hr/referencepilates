<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <title>{{ __('Référence Pilates')}} | {{ $titlePage ?? ''}} </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="title" content="Référence Pilates | {{ $title ?? ''}}">
    <meta name="description" content="{{ $description ?? ''}}">
    <meta name="keywords" content="{{ $keywords ?? ''}}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/images/favicon.png')}}">
    <link rel="icon" type="image/png" href="{{asset('assets/images/favicon.png')}}">
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- icons -->
    <link href="{{asset('assets/admin/css/nucleo-svg.css')}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('clients/')}}/assets/css/icons.css">
    <!-- CSS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{asset('clients/')}}/assets/css/uikit.css">
    @livewireStyles
    <link rel="stylesheet" href="https://unpkg.com/flowbite@1.5.1/dist/flowbite.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{asset('clients/')}}/assets/css/style.css">
</head>
<body class="g-sidenav-show bg-gray-100 !font-sans">
<div id="wrapper" class="is-verticle">
    <x-includes.clients.navbar />
    <div class="main_content bg-gradient-to-b from-violet-50 md:from-violet-50">
        {{ $slot }}
        <x-includes.clients.footer />
        <x-includes.clients.sidebar />
    </div>
</div>

@stack('js')
@livewireScripts

<!-- Javascript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="{{asset('clients/')}}/assets/js/uikit.js"></script>
<script src="{{asset('clients/')}}/assets/js/tippy.all.min.js"></script>
<script src="{{asset('clients/')}}/assets/js/simplebar.js"></script>
<script src="{{asset('clients/')}}/assets/js/custom.js"></script>
<script src="{{asset('clients/')}}/assets/js/bootstrap-select.min.js"></script>

<!-- Ion Icons -->
<script type="module" src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.js"></script>

<!-- Fix ion-icons after Livewire DOM updates -->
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

    // Livewire 3
    document.addEventListener('livewire:updated', reloadIonIcons);

    // Livewire 2 fallback
    document.addEventListener('livewire:load', () => {
        if (typeof Livewire !== 'undefined' && Livewire.hook) {
            Livewire.hook('message.processed', reloadIonIcons);
        }
    });
</script>

<script src="https://unpkg.com/flowbite@1.5.1/dist/flowbite.js"></script>

</body>
</html>
