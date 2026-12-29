<div class="relative w-full max-w-4xl">

    {{-- ── Input ── --}}
    <div class="relative">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none z-10"
             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text"
               wire:model.live="query"
               wire:keydown.escape="resetData"
               wire:keydown.tab="resetData"
               placeholder="Rechercher une vidéo…" aria-label="Rechercher une vidéo"
               class="w-full text-sm py-3 pl-11 pr-10 bg-white border border-gray-200 rounded-[30px]
                      text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2
                      focus:ring-teal-400 focus:border-transparent transition-colors duration-150 shadow-sm"/>
        {{-- Clear button --}}
        @if(!empty($query))
            <button wire:click="resetData"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-lg
                           bg-gray-100 hover:bg-gray-200 flex items-center justify-center
                           transition-colors duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        @endif
    </div>

    @if(!empty($query))

        {{-- ── Backdrop ── --}}
        <div class="fixed inset-0 z-40" wire:click="resetData"></div>

        {{-- ── Dropdown ── --}}
        <div class="absolute top-full left-0 right-0 mt-2 z-50
                    bg-white rounded-2xl border border-gray-100 shadow-2xl"
             style="min-width: min(520px, calc(100vw - 1.5rem)); max-height: 480px; overflow-y: auto;">

            @if(!$hasAccess)

                {{-- ══════ NOT SUBSCRIBED — upsell state ══════ --}}
                <div class="flex flex-col items-center justify-center py-12 px-8 text-center">
                    <span class="w-16 h-16 rounded-2xl bg-teal-50 border border-teal-100
                                 flex items-center justify-center mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                    </span>

                    <p class="rp-heading mb-2" style="font-size:16px;">Recherche réservée aux abonnés</p>
                    <p class="rp-body-text rp-body-text--sm max-w-xs mb-6">
                        Abonnez-vous pour rechercher et accéder à l'ensemble de nos vidéos de Pilates,
                        où que vous soyez.
                    </p>

                    <a href="{{ route('checkout.index') }}" class="rp-btn rp-btn--teal" style="padding:12px 28px;">
                        <span class="rp-btn__main">S'abonner maintenant</span>
                    </a>
                </div>

            @elseif($videos && count($videos))

                {{-- Header --}}
                <div class="px-5 py-3.5 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">
                            {{ count($videos) }} résultat{{ count($videos) > 1 ? 's' : '' }} pour
                            <span class="text-teal-600 normal-case tracking-normal">"{{ $query }}"</span>
                        </p>
                    </div>
                </div>

                {{-- Results --}}
                <div class="p-3 flex flex-col gap-1">
                    @foreach($videos as $video)
                        <a href="{{ route('dashboard.courses.show', $video->vimeo_link) }}"
                           class="flex items-center gap-4 px-4 py-3.5 rounded-xl
                                  hover:bg-teal-50 border border-transparent hover:border-teal-100
                                  transition-all duration-150 group">

                            {{-- Thumbnail --}}
                            <div class="shrink-0 w-16 h-12 rounded-xl overflow-hidden border border-gray-100 bg-gray-50">
                                <img src="{{ asset('storage/' . $video->image) }}"
                                     alt="{{ $video->title }}"
                                     class="w-full h-full object-cover">
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-900 truncate mb-1.5
                                          group-hover:text-teal-700 transition-colors duration-150">
                                    {{ $video->title }}
                                </p>
                                <div class="flex items-center flex-wrap gap-1.5">
                                    @if($video->category)
                                        <span class="inline-flex items-center gap-1 text-xs font-bold
                                                     bg-gray-100 border border-gray-200 text-gray-600
                                                     px-2.5 py-1 rounded-full">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                            {{ $video->category->name }}
                                        </span>
                                    @endif
                                    @if($video->level)
                                        <span class="inline-flex items-center gap-1 text-xs font-bold
                                                     bg-teal-50 border border-teal-100 text-teal-700
                                                     px-2.5 py-1 rounded-full">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                            </svg>
                                            {{ $video->level }}
                                        </span>
                                    @endif
                                    @if($video->duration)
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold
                                                     text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $video->duration }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Arrow --}}
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-4 h-4 text-gray-300 group-hover:text-teal-500
                                        transition-colors duration-150 shrink-0"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endforeach
                </div>

                {{-- Footer --}}
                <div class="px-5 py-3 border-t border-gray-100 bg-gray-50 rounded-b-2xl">
                    <p class="text-xs text-gray-400 font-semibold text-center">
                        Appuyez sur <kbd class="px-1.5 py-0.5 bg-white border border-gray-200 rounded text-xs font-mono text-gray-500">Échap</kbd> pour fermer
                    </p>
                </div>

            @else

                {{-- Empty state --}}
                <div class="flex flex-col items-center justify-center py-12 px-6 text-center">
                    <span class="w-14 h-14 rounded-2xl bg-gray-50 border border-gray-100
                                 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <p class="text-sm font-bold text-gray-700 mb-1">Aucun résultat</p>
                    <p class="text-xs text-gray-400 leading-relaxed max-w-xs">
                        Aucune vidéo ne correspond à
                        <span class="font-semibold text-gray-600">"{{ $query }}"</span>.
                        Essayez un autre mot-clé.
                    </p>
                </div>

            @endif
        </div>
    @endif
</div>
