<x-filament-widgets::widget>
    <x-filament::section heading="Activité récente">
        <ul class="space-y-1">
            @forelse($feed as $item)
                <li class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/5 transition-colors">

                    {{-- Icon avatar --}}
                    @if($item['type'] === 'signup')
                        <div class="w-8 h-8 rounded-full bg-success-500/15 flex items-center justify-center shrink-0">
                            <x-heroicon-m-user-plus class="w-4 h-4 text-success-400" />
                        </div>
                    @else
                        <div class="w-8 h-8 rounded-full bg-primary-500/15 flex items-center justify-center shrink-0">
                            <x-heroicon-m-play-circle class="w-4 h-4 text-primary-400" />
                        </div>
                    @endif

                    {{-- Text --}}
                    <div class="flex-1 min-w-0">
                        @if($item['type'] === 'signup')
                            @php $parts = explode(' — ', $item['text'], 2); @endphp
                            <p class="text-sm text-gray-300 truncate">
                                <span class="text-gray-500">Inscription</span>
                                — <span class="font-medium text-white">{{ $parts[1] ?? '' }}</span>
                            </p>
                        @else
                            @php
                                preg_match('/^(.+?) a regardé (.+)$/', $item['text'], $m);
                                $who  = $m[1] ?? '';
                                $what = $m[2] ?? $item['text'];
                            @endphp
                            <p class="text-sm text-gray-300 truncate">
                                <span class="font-medium text-white">{{ $who }}</span>
                                <span class="text-gray-500"> a regardé</span>
                                <span class="text-gray-300"> {{ $what }}</span>
                            </p>
                        @endif
                    </div>

                    {{-- Time --}}
                    <span class="text-xs text-gray-500 whitespace-nowrap shrink-0">{{ $item['time'] }}</span>

                </li>
            @empty
                <li class="py-6 text-sm text-gray-500 text-center">
                    Aucune activité récente.
                </li>
            @endforelse
        </ul>
    </x-filament::section>
</x-filament-widgets::widget>
