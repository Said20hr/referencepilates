@php
    $titlePage = $titlePage ?? match (request()->route()?->getName()) {
        'login'                                        => 'Connexion',
        'register'                                     => 'Créer un compte',
        'password.request', 'password.reset'           => 'Mot de passe oublié',
        'password.confirm'                             => 'Confirmer le mot de passe',
        'verification.notice'                          => 'Vérifier votre e-mail',
        'two-factor.login'                             => 'Vérification en deux étapes',
        'checkout.index'                               => 'Abonnement',
        'thank.you'                                    => 'Merci',
        default                                        => 'Pilates en ligne',
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {{-- SEO --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ __('Référence Pilates')}} | {{ $titlePage }}</title>

    @if(request()->routeIs('register', 'login'))
        <meta name="description" content="{{ request()->routeIs('register') ? 'Créez votre compte Référence Pilates. '.\App\Models\Plan::offer() : 'Connectez-vous à votre espace Référence Pilates pour retrouver vos séances.' }}">
        <link rel="canonical" href="{{ url()->current() }}">
    @endif

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#000000"/>

    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('guest/img/favicon-192.png')}}">
    <link rel="icon" type="image/png" href="{{asset('guest/img/favicon-192.png')}}">
    @if(request()->routeIs('checkout.*')){{-- the only visitor page with ion-icon --}}
        <script type="module" src="https://unpkg.com/ionicons@7/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7/dist/ionicons/ionicons.js"></script>
    @endif
    @include('components.guest.includes.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

</head>
<body class="text-blueGray-700 antialiased">

<x-guest.includes.header/>

{{ $slot }}

<x-guest.includes.footer/>

@stack('modals')
@livewireScriptConfig

<script>
    (function () {
        if (document.getElementById("get-current-year")) {
            document.getElementById("get-current-year").innerHTML = new Date().getFullYear();
        }
    })();
</script>

@if(!app()->isLocal())
    <script>
        window.axeptioSettings = {
            clientId: "6399df26b75018a2246af72c",
            cookiesVersion: "référence pilates-fr",
        };
        (function(d, s) {
            var t = d.getElementsByTagName(s)[0], e = d.createElement(s);
            e.async = true; e.src = "//static.axept.io/sdk.js";
            t.parentNode.insertBefore(e, t);
        })(document, "script");
    </script>
@endif

</body>
</html>
