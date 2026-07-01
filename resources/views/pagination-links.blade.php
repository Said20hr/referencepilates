@if ($paginator->hasPages())
    <ul class="flex justify-center xl:my-12 lg:my-12 my-8 items-center gap-2">

        {{-- ── Previous ── --}}
        @if ($paginator->onFirstPage())
            <li class="w-10 h-10 rounded-full border-2 border-gray-200 bg-gray-50 text-gray-300
                   flex items-center justify-center cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </li>
        @else
            <li wire:click="previousPage"
                class="w-10 h-10 rounded-full border-2 border-gray-300 bg-white text-gray-700
                   flex items-center justify-center cursor-pointer transition-all duration-150
                   hover:border-[#322218] hover:bg-[#322218] hover:text-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </li>
        @endif

        {{-- ── Page numbers ── --}}
        @foreach ($elements as $element)

            {{-- "..." separator --}}
            @if (is_string($element))
                <li class="w-10 h-10 flex items-center justify-center" style="font-family:'Raleway',sans-serif;font-size:14px;font-weight:600;color:#9c8a7a;">
                    {{ $element }}
                </li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li wire:click="gotoPage({{ $page }})"
                            class="w-10 h-10 rounded-full bg-teal-700 border-2 border-teal-700 text-white
                               flex items-center justify-center cursor-pointer shadow-md"
                            style="font-family:'Raleway',sans-serif;font-size:14px;font-weight:700;">
                            {{ $page }}
                        </li>
                    @else
                        <li wire:click="gotoPage({{ $page }})"
                            class="w-10 h-10 rounded-full border-2 border-gray-300 bg-white text-gray-700
                               flex items-center justify-center cursor-pointer transition-all duration-150
                               hover:border-teal-500 hover:text-teal-700"
                            style="font-family:'Raleway',sans-serif;font-size:14px;font-weight:600;">
                            {{ $page }}
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- ── Next ── --}}
        @if ($paginator->hasMorePages())
            <li wire:click="nextPage"
                class="w-10 h-10 rounded-full border-2 border-gray-300 bg-white text-gray-700
                   flex items-center justify-center cursor-pointer transition-all duration-150
                   hover:border-[#322218] hover:bg-[#322218] hover:text-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </li>
        @else
            <li class="w-10 h-10 rounded-full border-2 border-gray-200 bg-gray-50 text-gray-300
                   flex items-center justify-center cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </li>
        @endif

    </ul>
@endif
