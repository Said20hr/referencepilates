<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {{-- SEO --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ __('Référence Pilates')}} | {{ $titlePage ?? '' }}</title>
    <meta name="title" content="Référence Pilates | {{ $title ?? '' }}">
    <meta name="description" content="{{ $description ?? '' }}">
    <meta name="keywords" content="{{ $keywords ?? '' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Site name for Google and social networks (Google reads the WebSite name below). --}}
    <meta name="application-name" content="Référence Pilates">
    <meta property="og:site_name" content="Référence Pilates">
    <meta property="og:title" content="Référence Pilates | {{ $titlePage ?? '' }}">
    <meta property="og:description" content="{{ $description ?? '' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="fr_FR">
    @if(request()->is('/'))
        <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Référence Pilates', 'alternateName' => 'Reference Pilates', 'url' => url('/')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @endif

    <meta name="theme-color" content="#000000"/>
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('guest/img/favicon.png')}}">
    <link rel="icon" type="image/png" href="{{asset('guest/img/favicon.png')}}">
    <link rel="stylesheet" href="{{asset('guest/vendor/@fortawesome/fontawesome-free/css/all.min.css')}}"/>
    <link href="https://vjs.zencdn.net/7.19.2/video-js.css" rel="stylesheet" />
    <script type="module" src="https://unpkg.com/ionicons@7/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7/dist/ionicons/ionicons.js"></script>
    <link rel="stylesheet" href="{{asset('clients/')}}/assets/css/uikit.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.js"></script>
</head>
<body class="text-blueGray-700 antialiased">

<x-guest.includes.header/>

{{ $slot }}

<x-guest.includes.footer/>

@stack('modals')
@livewireScripts

<script>
    (function () {
        if (document.getElementById("get-current-year")) {
            document.getElementById("get-current-year").innerHTML = new Date().getFullYear();
        }
    })();

    function toggleNavbar(collapseID) {
        document.getElementById(collapseID).classList.toggle("hidden");
        document.getElementById(collapseID).classList.toggle("block");
    }

    function openDropdown(event, dropdownID) {
        let element = event.target;
        while (element.nodeName !== "A") {
            element = element.parentNode;
        }
        Popper.createPopper(element, document.getElementById(dropdownID), {
            placement: "bottom-start",
        });
        document.getElementById(dropdownID).classList.toggle("hidden");
        document.getElementById(dropdownID).classList.toggle("block");
    }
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

@if(\App\Support\SiteEditor::canEdit())
    @include('components.site-editor')
@endif
</body>
</html>
