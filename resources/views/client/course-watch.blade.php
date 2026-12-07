<x-layouts.client title_page="{{$video->title}}" title="{{$video->seo_title}}" description="{{$video->seo_description}}"
                  keywords="{{$video->meta_keywords}}">

    <div class="min-h-screen pb-40 select-none" style="background:#f5f0eb;" oncontextmenu="return false;">

        {{-- ══════════════════════════════════════════════
             VIDEO PLAYER
        ══════════════════════════════════════════════ --}}
        <div class="w-full bg-black">
            <div class="container mx-auto max-w-5xl px-0">
                <div id="rp-player" class="rp-player" oncontextmenu="return false;">
                    <iframe id="rp-player-frame"
                        data-src="https://player.vimeo.com/video/{{ $video->vimeo_link }}?h=9f7a3265f6&title=0&byline=0&portrait=0&dnt=1&playsinline=1"
                        allow="autoplay; fullscreen; picture-in-picture"
                        allowfullscreen
                        referrerpolicy="strict-origin-when-cross-origin"
                        title="{{ $video->title }}"></iframe>

                    {{-- Member watermark: discourages screen recordings being shared. --}}
                    <div class="rp-player__mark" aria-hidden="true">{{ auth()->user()->email }}</div>

                    <button type="button" id="rp-fullscreen" class="rp-player__fs" hidden
                            aria-label="Plein écran" title="Plein écran">
                        <svg class="rp-fs-enter" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                        <svg class="rp-fs-exit" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════
             MAIN CONTENT
        ══════════════════════════════════════════════ --}}
        <div class="container xl:px-6 px-6 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                {{-- ══════════════════════════════════════════════
                     LEFT COLUMN
                ══════════════════════════════════════════════ --}}
                <div class="lg:col-span-2 flex flex-col gap-6">

                    {{-- ── Title card ── --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">

                        <div class="flex items-start justify-between gap-4 mb-5">
                            <h3 class="rp-heading rp-heading--sm leading-snug">
                                {{ $video->title }}
                            </h3>
                        </div>

                        {{-- Meta pills --}}
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="shrink-0 flex items-center gap-1.5 bg-teal-50 border border-teal-100
                                         text-teal-700 text-xs font-bold px-3 py-1.5 rounded-full ">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{ number_format($video->viewersCount(), 0, ',', ' ') }} vues
                            </span>
                            @if($video->duration)
                                <span class="flex items-center gap-1.5 text-xs font-semibold text-gray-500
                                             bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $video->duration }}
                                </span>
                            @endif
                            @if($video->level)
                                <span class="flex items-center gap-1.5 text-xs font-semibold text-gray-500
                                             bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    {{ $video->level }}
                                </span>
                            @endif
                            <span class="flex items-center gap-1.5 text-xs font-semibold text-teal-700
                                         bg-teal-50 border border-teal-100 px-3 py-1.5 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                                Exclusif membres
                            </span>
                            @foreach($video->tags as $tag)
                                <span class="text-xs font-bold px-3 py-1.5 rounded-full text-white"
                                      style="background-color:#A40D77">
                                    # {{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- ── Description ── --}}
                    @if($video->body)
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6"
                             x-data="{ expanded: false }">
                            <p class="rp-label mb-4">Description de la séance</p>
                            <div class="rp-body-text" :class="expanded ? '' : 'line-clamp-3'">
                                {!! $video->body !!}
                            </div>
                            <button @click="expanded = !expanded"
                                    class="mt-4 flex items-center gap-1.5 text-xs font-bold text-teal-600 hover:text-teal-800
                                           transition-colors duration-150">
                                <span x-text="expanded ? 'Réduire la description' : 'Lire la description complète'"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-200"
                                     :class="expanded ? 'rotate-180' : ''"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </div>
                    @endif

                    {{-- ── Tips card ── --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                        <p class="rp-label mb-5">Conseils avant de commencer</p>
                        <ul class="flex flex-col gap-4">
                            @foreach([
                                'Préparez un tapis confortable et assurez-vous d\'avoir suffisamment d\'espace autour de vous.',
                                'Portez des vêtements souples qui ne gênent pas vos mouvements.',
                                'Hydratez-vous avant et après la séance.',
                                'Écoutez votre corps et adaptez l\'intensité à votre niveau du moment.',
                            ] as $tip)
                                <li class="flex items-start gap-4">
                                    <span class="shrink-0 w-6 h-6 rounded-full bg-teal-50 border border-teal-100
                                                 flex items-center justify-center mt-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-teal-500" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3"/>
                                        </svg>
                                    </span>
                                    <span class="rp-body-text">{{ $tip }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                </div>

                {{-- ══════════════════════════════════════════════
                     RIGHT SIDEBAR
                ══════════════════════════════════════════════ --}}
                <div class="flex flex-col gap-6">

                    {{-- ── Meta card ── --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                        <p class="rp-label mb-5">À propos de cette séance</p>
                        <ul class="flex flex-col gap-4">
                            @if($video->duration)
                                <li class="flex items-center gap-4">
                                    <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Durée</p>
                                        <p class="text-base font-bold text-gray-800">{{ $video->duration }}</p>
                                    </div>
                                </li>
                                <li class="h-px bg-gray-100"></li>
                            @endif
                            @if($video->level)
                                <li class="flex items-center gap-4">
                                    <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Niveau</p>
                                        <p class="text-base font-bold text-gray-800">{{ $video->level }}</p>
                                    </div>
                                </li>
                                <li class="h-px bg-gray-100"></li>
                            @endif
                            <li class="flex items-center gap-4">
                                <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Vues</p>
                                    <p class="text-base font-bold text-gray-800">{{ number_format($video->viewersCount(), 0, ',', ' ') }}</p>
                                </div>
                            </li>
                            @if($video->tags->count())
                                <li class="h-px bg-gray-100"></li>
                                <li class="flex items-start gap-4">
                                    <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Tags</p>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($video->tags as $tag)
                                                <span class="text-xs font-bold px-2.5 py-1 rounded-full text-white"
                                                      style="background-color:#A40D77">
                                                    # {{ $tag->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                </li>
                            @endif
                        </ul>

                        <div class="mt-6 pt-5 border-t border-dashed border-gray-200">
                            <a href="{{ route('dashboard.courses.index') }}"
                               class="rp-btn rp-btn--teal rp-btn--full w-full">
                                <span class="rp-btn__main">Toutes les vidéos</span>
                                <span class="rp-btn__sub">Parcourir la bibliothèque</span>
                            </a>
                        </div>
                    </div>

                    {{-- ── Instructors card ── --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                        <p class="rp-label mb-5">Vos instructeurs</p>

                        <div class="flex flex-col gap-5">

                            {{-- Cyrille --}}
                            <div class="flex items-start gap-4">
                                <img src="{{ asset('guest/img/coaches/cyrille.webp') }}"
                                     alt="Cyrille PESCHER"
                                     class="w-16 h-16 rounded-2xl object-cover object-top border border-gray-100 shadow-sm shrink-0">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Cyrille PESCHER</p>
                                    <p class="text-xs text-teal-600 font-semibold mt-0.5">Formateur & Instructeur Pilates</p>
                                    <p class="text-xs text-gray-400 leading-relaxed mt-1.5">
                                        Expert de la méthode Pilates, passionné par la transmission et le mouvement juste.
                                    </p>
                                </div>
                            </div>

                            <div class="h-px bg-gray-100"></div>

                            {{-- Saïda --}}
                            <div class="flex items-start gap-4">
                                <img src="{{ asset('guest/img/coaches/saida.webp') }}"
                                     alt="Saïda SOLA"
                                     class="w-16 h-16 rounded-2xl object-cover object-top border border-gray-100 shadow-sm shrink-0">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Saïda SOLA</p>
                                    <p class="text-xs text-teal-600 font-semibold mt-0.5">Instructrice Pilates</p>
                                    <p class="text-xs text-gray-400 leading-relaxed mt-1.5">
                                        Instructrice certifiée, elle guide avec bienveillance et précision à chaque séance.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- ── Tip card ── --}}
                    <div class="bg-teal-600 rounded-2xl px-6 py-7">
                        <p class="text-xs font-bold uppercase tracking-widest text-teal-200 mb-3">Le saviez-vous ?</p>
                        <div class="rp-rule rp-rule--teal mb-4"></div>
                        <p class="text-sm font-semibold text-white leading-relaxed">
                            Pratiquer le Pilates 2 à 3 fois par semaine améliore significativement la posture et réduit les douleurs dorsales en moins de 4 semaines.
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════
             RECOMMENDED VIDEOS
        ══════════════════════════════════════════════ --}}
        @if($other_videos->count() > 0)
            <div class="container xl:px-6 px-6 py-10">

                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="rp-label mb-2">Recommandées</p>
                        <h2 class="rp-heading rp-heading--sm">D'autres séances pour vous</h2>
                    </div>
                    <a href="{{ route('dashboard.courses.index') }}"
                       class="flex items-center gap-1.5 text-xs font-bold text-teal-600 hover:text-teal-800 transition-colors duration-150">
                        Voir tout
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="rp-rule mb-10"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"
                     x-data="{ visible: 3 }">

                    @foreach($other_videos as $index => $other)
                        @php
                            $placeholders = [
                                'Une séance guidée pas à pas pour renforcer les muscles profonds et améliorer votre posture.',
                                'Travaillez votre gainage et votre équilibre avec précision et bienveillance.',
                                'Des exercices ciblés pour développer la conscience corporelle et la fluidité du geste.',
                                'Une pratique complète alliant concentration, contrôle et progression à votre rythme.',
                                'Renforcez votre centre et retrouvez un alignement durable grâce à la méthode Pilates.',
                            ];
                            $excerpt = $other->excerpt
                                ? \Illuminate\Support\Str::words($other->excerpt, 14)
                                : $placeholders[$other->id % count($placeholders)];
                        @endphp

                        <div x-show="visible >= {{ $index + 1 }}"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="bg-white rounded-2xl border border-gray-100 shadow-sm
                                    hover:shadow-lg hover:-translate-y-0.5
                                    transition-all duration-200 overflow-hidden flex flex-col group">

                            <a href="{{ route('dashboard.courses.show', $other->vimeo_link) }}"
                               class="relative block overflow-hidden shrink-0">
                                <img src="{{ asset('storage/' . $other->image) }}"
                                     alt="{{ $other->title }}"
                                     class="w-full aspect-video object-cover transition-transform duration-500 group-hover:scale-105">

                                @if($other->seen())
                                    <span class="absolute top-3 left-3 flex items-center gap-1.5
                                                 bg-black/60 backdrop-blur-sm text-white text-xs font-semibold
                                                 px-3 py-1.5 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Déjà vue
                                    </span>
                                @elseif($other->hot())
                                    <span class="absolute top-3 left-3 flex items-center gap-1.5
                                                 bg-black/60 backdrop-blur-sm text-white text-xs font-semibold
                                                 px-3 py-1.5 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        Nouvelle
                                    </span>
                                @endif

                                <div class="absolute bottom-0 inset-x-0 flex items-center gap-4 px-4 py-3
                                            bg-gradient-to-t from-black/75 to-transparent">
                                    @if($other->duration)
                                        <span class="flex items-center gap-1.5 text-white text-xs font-semibold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $other->duration }}
                                        </span>
                                    @endif
                                    @if($other->level)
                                        <span class="flex items-center gap-1.5 text-white text-xs font-semibold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                            </svg>
                                            {{ $other->level }}
                                        </span>
                                    @endif
                                </div>
                            </a>

                            {{-- Card body --}}
                            <div class="flex flex-col flex-1 px-6 pt-5 pb-6">
                                <h3 class="text-base font-bold text-gray-900 leading-snug mb-2 line-clamp-2">
                                    {{ $other->title }}
                                </h3>
                                <p class="text-sm text-gray-500 leading-relaxed line-clamp-2 mb-5 flex-1">
                                    {{ $excerpt }}
                                </p>
                                <div class="h-px bg-gray-100 mb-5"></div>
                                <a href="{{ route('dashboard.courses.show', $other->vimeo_link) }}"
                                   class="rp-btn rp-btn--outline rp-btn--full w-full">
                                    <span class="rp-btn__main">Voir la séance</span>
                                </a>
                            </div>
                        </div>
                    @endforeach

                    {{-- Show more --}}
                    @if($other_videos->count() > 3)
                        <div class="lg:col-span-3 md:col-span-2 col-span-1 flex flex-col items-center gap-5 pt-6"
                             x-show="visible < {{ $other_videos->count() }}">
                            <p class="text-xs text-gray-400 font-semibold uppercase tracking-widest">
                                <span x-text="Math.min(visible, {{ $other_videos->count() }})"></span>
                                sur {{ $other_videos->count() }} séances affichées
                            </p>
                            <div class="w-48 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-teal-500 rounded-full transition-all duration-300"
                                     :style="`width: ${Math.min(visible / {{ $other_videos->count() }} * 100, 100)}%`">
                                </div>
                            </div>
                            <button @click="visible += 3" class="rp-btn rp-btn--teal">
                                <span class="rp-btn__main">Voir plus de séances</span>
                                <span class="rp-btn__sub">Découvrir d'autres vidéos recommandées</span>
                            </button>
                        </div>

                        <div class="lg:col-span-3 md:col-span-2 col-span-1 flex justify-center pt-4"
                             x-show="visible >= {{ $other_videos->count() }}">
                            <a href="{{ route('dashboard.courses.index') }}" class="rp-btn rp-btn--outline">
                                <span class="rp-btn__main">Parcourir toute la bibliothèque</span>
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        @endif

    </div>

    @push('js')
        <script src="https://player.vimeo.com/api/player.js"></script>
        <script>
            // ── Player: our own fullscreen keeps the watermark on screen. Phones
            //    without element fullscreen (iPhone) keep Vimeo's own button. ──
            const wrap = document.getElementById('rp-player');
            const iframe = document.getElementById('rp-player-frame');
            const fsButton = document.getElementById('rp-fullscreen');
            const canFullscreen = !!(wrap.requestFullscreen || wrap.webkitRequestFullscreen);

            iframe.src = iframe.dataset.src + (canFullscreen ? '&fullscreen=0' : '');
            const player = new Vimeo.Player(iframe);

            if (canFullscreen) {
                fsButton.hidden = false;
                const isFull = () => document.fullscreenElement || document.webkitFullscreenElement;
                const toggle = () => isFull()
                    ? (document.exitFullscreen || document.webkitExitFullscreen).call(document)
                    : (wrap.requestFullscreen || wrap.webkitRequestFullscreen).call(wrap);
                fsButton.addEventListener('click', toggle);
                document.addEventListener('keydown', e => {
                    if ((e.key === 'f' || e.key === 'F') && !['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName)) toggle();
                });
                ['fullscreenchange', 'webkitfullscreenchange'].forEach(ev =>
                    document.addEventListener(ev, () => wrap.classList.toggle('is-fullscreen', !!isFull())));
            }

            // Move the watermark now and then so it can't simply be cropped out.
            const mark = wrap.querySelector('.rp-player__mark');
            const spots = [['8%', '10%'], ['70%', '12%'], ['12%', '78%'], ['62%', '74%'], ['38%', '44%']];
            let spot = 0;
            setInterval(() => { spot = (spot + 1) % spots.length; mark.style.left = spots[spot][0]; mark.style.top = spots[spot][1]; }, 25000);

            // ── Watch progress: resume where the member stopped, save as they watch ──
            (() => {
                const url = @json(route('dashboard.courses.progress', $video));
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                const resumeAt = {{ (int) ($resumeAt ?? 0) }};
                let duration = 0, lastSent = -1;

                player.getDuration().then(d => {
                    duration = d;
                    if (resumeAt > 5 && resumeAt < d - 10) player.setCurrentTime(resumeAt).catch(() => {});
                });

                const send = (seconds, force = false) => {
                    if (!duration || !token) return;
                    if (!force && Math.abs(seconds - lastSent) < 15) return;
                    lastSent = seconds;
                    const body = new FormData();
                    body.append('seconds', Math.floor(seconds));
                    body.append('duration', Math.floor(duration));
                    body.append('_token', token);
                    if (force && navigator.sendBeacon) { navigator.sendBeacon(url, body); return; }
                    fetch(url, { method: 'POST', body, headers: { 'Accept': 'application/json' }, credentials: 'same-origin' }).catch(() => {});
                };

                player.on('timeupdate', e => { duration = e.duration || duration; send(e.seconds); });
                player.on('pause', e => send(e.seconds, true));
                player.on('ended', () => send(duration, true));
                window.addEventListener('pagehide', () => player.getCurrentTime().then(t => send(t, true)).catch(() => {}));
            })();

            // ── Basic content protection ──────────────────────
            // Disable right-click context menu
            document.addEventListener('contextmenu', e => e.preventDefault());

            // Disable text selection
            document.addEventListener('selectstart', e => e.preventDefault());

            // Disable common dev-tools / save / print shortcuts
            document.addEventListener('keydown', e => {
                const blocked =
                    e.key === 'F12' ||
                    (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(e.key)) ||
                    (e.ctrlKey && ['s', 'S', 'p', 'P', 'u', 'U'].includes(e.key)) ||
                    (e.metaKey && ['s', 'S', 'p', 'P'].includes(e.key));

                if (blocked) e.preventDefault();
            });

            // Pause playback if the tab loses visibility (basic deterrent against screen recording handoff)
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    player.pause().catch(() => {});
                }
            });
        </script>
    @endpush

</x-layouts.client>
