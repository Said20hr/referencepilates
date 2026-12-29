{{-- The three fonts used at the top of every page, asked for before the stylesheet is read. --}}
@unless(app()->runningUnitTests() || is_file(public_path('hot')))
    <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset('resources/fonts/manrope-latin.woff2') }}" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset('resources/fonts/fraunces-latin.woff2') }}" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset('resources/fonts/fraunces-italic-latin.woff2') }}" crossorigin>
@endunless
