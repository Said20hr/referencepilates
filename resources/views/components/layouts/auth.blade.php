<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Référence Pilates') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&display=swap">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('guest/img/favicon.png')}}">
    <link rel="icon" type="image/png" href="{{asset('guest/img/favicon.png')}}">
    @livewireStyles
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900">

<x-banner />

<div class="min-h-screen flex flex-col">

    {{-- Top navigation --}}
    @if (isset($navigation))
        {{ $navigation }}
    @endif

    {{-- Page Heading --}}
    @if (isset($header))
        <header class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <div>
                    @if (isset($headerLabel))
                        <p class="rp-label mb-1">{{ $headerLabel }}</p>
                    @endif
                    <h1 class="rp-heading rp-heading--sm">{{ $header }}</h1>
                </div>
                @if (isset($headerActions))
                    <div class="flex items-center gap-3">
                        {{ $headerActions }}
                    </div>
                @endif
            </div>
        </header>
    @endif

    {{-- Page Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    @if (isset($footer))
        {{ $footer }}
    @else
        <footer class="bg-white border-t border-gray-200 py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="rp-body-text rp-body-text--sm">
                    © {{ date('Y') }} <span class="font-semibold text-gray-700">Référence Pilates</span>. Tous droits réservés.
                </p>
                <div class="flex items-center gap-5">
                    <a href="{{ route('terms.show') }}"
                       class="text-xs text-gray-400 hover:text-teal-600 transition-colors duration-150 uppercase tracking-wider font-medium">
                        CGU
                    </a>
                    <a href="{{ route('policy.show') }}"
                       class="text-xs text-gray-400 hover:text-teal-600 transition-colors duration-150 uppercase tracking-wider font-medium">
                        Confidentialité
                    </a>
                    <a href="{{ route('contact') }}"
                       class="text-xs text-gray-400 hover:text-teal-600 transition-colors duration-150 uppercase tracking-wider font-medium">
                        Contact
                    </a>
                </div>
            </div>
        </footer>
    @endif

</div>

@stack('modals')
@livewireScripts

</body>

</html>
