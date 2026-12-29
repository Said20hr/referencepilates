<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {{-- SEO --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#000000"/>
    <title>{{ __('Référence Pilates')}} | {{ $title ?? 'Page indisponible' }}</title>
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('guest/img/favicon-192.png')}}">
    <link rel="icon" type="image/png" href="{{asset('guest/img/favicon-192.png')}}">
    <link rel="stylesheet" href="{{asset('guest/vendor/@fortawesome/fontawesome-free/css/all.min.css')}}"/>

    <!-- Fonts -->

    <!-- Styles -->
    <link rel="stylesheet" href="{{asset('clients/')}}/assets/css/uikit.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles


</head>
<body class="text-blueGray-700 antialiased">




{{ $slot }}


@livewireScriptConfig
</body>
</html>
