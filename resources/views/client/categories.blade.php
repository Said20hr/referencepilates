<x-layouts.client title_page="Espace client | Catégories">

    <div class="min-h-screen pb-28" style="background:#faf8f5">

        {{-- ══════════════════════════════════════════════════
             MASTHEAD
        ══════════════════════════════════════════════════ --}}
        <div class="px-6 xl:px-12 pt-12 pb-8 bg-white border-b border-gray-200">
            <div class="flex items-start justify-between gap-6 flex-wrap">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-teal-600 mb-3">
                        Mon espace · Contenu
                    </p>
                    <h1 class="text-3xl font-black text-gray-900 leading-tight">
                        Nos Catégories
                    </h1>
                    <p class="text-sm font-medium text-gray-500 mt-1">
                        Tout le contenu de votre abonnement, organisé pour vous.
                    </p>
                </div>

                @php
                    $roots       = $categories->whereNull('parent_id')->sortBy('order')->values();
                    $totalVideos = $categories->sum(fn($c) => $c->videos()->count());
                @endphp

                <div class="shrink-0 flex flex-col items-end gap-1 pt-1">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest
                                 text-emerald-800 bg-emerald-50 border-2 border-emerald-200
                                 px-3.5 py-1.5 rounded-full">
                        <ion-icon name="checkmark-circle" class="text-emerald-600 text-sm"></ion-icon>
                        Accès illimité
                    </span>
                    <p class="text-xs font-semibold text-gray-400">
                        {{ $totalVideos }} vidéo{{ $totalVideos > 1 ? 's' : '' }}
                        · {{ $roots->count() }} catégorie{{ $roots->count() > 1 ? 's' : '' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════
             GRID
        ══════════════════════════════════════════════════ --}}
        <div class="px-6 xl:px-12 pt-8">

            @php
                $tones = [
                    ['accent' => 'bg-teal-600',   'light' => 'bg-teal-50',   'border' => 'border-teal-200',   'text' => 'text-teal-700',   'dot' => 'bg-teal-500',   'btn' => 'bg-teal-600'],
                    ['accent' => 'bg-violet-600',  'light' => 'bg-violet-50', 'border' => 'border-violet-200', 'text' => 'text-violet-700', 'dot' => 'bg-violet-500', 'btn' => 'bg-violet-600'],
                    ['accent' => 'bg-pink-700',    'light' => 'bg-pink-50',   'border' => 'border-pink-200',   'text' => 'text-pink-700',   'dot' => 'bg-pink-500',   'btn' => 'bg-pink-700'],
                    ['accent' => 'bg-amber-700',   'light' => 'bg-amber-50',  'border' => 'border-amber-200',  'text' => 'text-amber-700',  'dot' => 'bg-amber-500',  'btn' => 'bg-amber-700'],
                    ['accent' => 'bg-sky-700',     'light' => 'bg-sky-50',    'border' => 'border-sky-200',    'text' => 'text-sky-700',    'dot' => 'bg-sky-500',    'btn' => 'bg-sky-700'],
                    ['accent' => 'bg-emerald-700', 'light' => 'bg-emerald-50','border' => 'border-emerald-200','text' => 'text-emerald-700','dot' => 'bg-emerald-500','btn' => 'bg-emerald-700'],
                ];
                $ti = 0;
            @endphp

            @forelse($roots as $root)
                @php
                    $tone       = $tones[$ti++ % count($tones)];
                    $kids       = $root->children->sortBy('order');
                    $hasKids    = $kids->isNotEmpty();
                    $directVids = $root->videos()->count();
                    $kidsVids   = $kids->sum(fn($k) => $k->videos()->count());
                    $treeTotal  = $directVids + $kidsVids;
                    $wid        = 'kids-' . $root->id;
                @endphp

                @if($loop->first)
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                        @endif

                        {{-- ══ CARD ══ --}}
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden
                            hover:shadow-xl transition-shadow duration-300 flex flex-col">

                            {{-- Image hero OR coloured header --}}
                            @if($root->picture)
                                <div class="aspect-square overflow-hidden relative shrink-0" style="background:linear-gradient(135deg,#3f7d74,#2f5f58);">
                                    <img src="{{ asset('storage/' . $root->picture) }}" aria-hidden="true"
                                         class="absolute inset-0 w-full h-full object-cover scale-110 blur-2xl opacity-60"
                                         alt="" onerror="this.style.display='none'">
                                    <img src="{{ asset('storage/' . $root->picture) }}"
                                         class="relative w-full h-full object-contain transition-transform duration-500 hover:scale-105"
                                         alt="{{ $root->name }}" onerror="this.style.display='none'">
                                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-black/60"></div>
                                    <div class="absolute bottom-0 left-0 right-0 px-5 pb-4">
                                        <h2 class="text-lg font-black text-white leading-tight">{{ $root->name }}</h2>
                                    </div>
                                </div>
                            @else
                                <div class="px-5 pt-5 pb-4 {{ $tone['light'] }} border-b {{ $tone['border'] }} relative shrink-0">
                                    <div class="flex items-start gap-3">
                                        <div class="shrink-0 w-10 h-10 rounded-xl {{ $tone['accent'] }}
                                            flex items-center justify-center mt-0.5">
                                            <ion-icon name="{{ $hasKids ? 'folder-open-outline' : 'play-circle-outline' }}"
                                                      class="text-white text-lg"></ion-icon>
                                        </div>
                                        <div>
                                            <h2 class="text-lg font-black text-gray-900 leading-tight">{{ $root->name }}</h2>
                                            @if($root->description)
                                                <p class="text-xs mt-0.5 font-medium text-gray-500 line-clamp-1">
                                                    {{ $root->description }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Body --}}
                            <div class="px-5 py-4 flex flex-col gap-4 flex-1">

                                {{-- Description when picture is used --}}
                                @if($root->picture && $root->description)
                                    <p class="text-xs font-medium text-gray-500 line-clamp-2">
                                        {{ $root->description }}
                                    </p>
                                @endif

                                {{-- Stats row --}}
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-7 h-7 rounded-lg {{ $tone['light'] }} {{ $tone['border'] }} border
                                            flex items-center justify-center shrink-0">
                                            <ion-icon name="play-outline" class="text-xs {{ $tone['text'] }}"></ion-icon>
                                        </div>
                                        <span class="text-sm font-extrabold {{ $tone['text'] }}">
                                    {{ $treeTotal }} vidéo{{ $treeTotal > 1 ? 's' : '' }}
                                </span>
                                    </div>

                                    @if($directVids > 0)
                                        <a href="{{ route('dashboard.courses.index', ['category' => $root->id]) }}"
                                           class="inline-flex items-center gap-1.5 text-xs font-bold text-white
                                          px-3 py-1.5 rounded-lg {{ $tone['btn'] }}
                                          hover:opacity-80 transition-opacity">
                                            <ion-icon name="play-outline" class="text-xs"></ion-icon>
                                            Voir les vidéos
                                        </a>
                                    @endif
                                </div>

                                {{-- Children pills --}}
                                @if($hasKids)
                                    <div class="border-t border-gray-100 pt-3">
                                        <div class="flex items-center justify-between mb-2.5">
                                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">
                                                Sous-catégories
                                            </p>
                                            <button class="flex items-center gap-1 text-xs font-bold {{ $tone['text'] }}
                                                   hover:opacity-70 transition-opacity"
                                                    data-target="{{ $wid }}">
                                                <span class="kids-label">Réduire</span>
                                                <ion-icon name="chevron-up-outline"
                                                          class="toggle-chev text-sm transition-transform duration-300"></ion-icon>
                                            </button>
                                        </div>

                                        <div id="{{ $wid }}"
                                             class="kids-wrap overflow-hidden transition-all duration-400"
                                             style="max-height:500px">
                                            <div class="flex flex-wrap gap-2 pb-1">
                                                @foreach($kids as $kid)
                                                    @php $kv = $kid->videos()->count(); @endphp
                                                    <a href="{{ route('dashboard.courses.index', ['category' => $root->id, 'subcategory' => $kid->id]) }}"
                                                       class="inline-flex items-center gap-2 border border-gray-200 bg-white
                                                      px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-700
                                                      hover:bg-teal-600 hover:text-white hover:border-teal-600
                                                      transition-all duration-200 group">
                                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $tone['dot'] }}
                                                             group-hover:bg-white"></span>
                                                        <span class="truncate max-w-[120px]">{{ $kid->name }}</span>
                                                        <span class="shrink-0 text-xs font-bold px-1.5 py-0.5 rounded-md
                                                             bg-gray-100 text-gray-500 tabular-nums
                                                             group-hover:bg-white/20 group-hover:text-white">
                                                    {{ $kv }}
                                                </span>
                                                        <ion-icon name="arrow-forward-outline"
                                                                  class="shrink-0 text-gray-300 text-xs
                                                                 group-hover:text-white"></ion-icon>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>

                        @if($loop->last)
                    </div>
                @endif

            @empty
                <div class="py-20 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4">
                        <ion-icon name="grid-outline" class="text-2xl text-gray-300"></ion-icon>
                    </div>
                    <p class="text-base font-bold text-gray-500">Aucune catégorie disponible</p>
                    <p class="text-sm mt-1 text-gray-400">Revenez bientôt.</p>
                </div>
            @endforelse

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-target]').forEach(btn => {
                const wrap = document.getElementById(btn.dataset.target);
                const icon = btn.querySelector('.toggle-chev');
                const lbl  = btn.querySelector('.kids-label');
                if (!wrap) return;

                btn.addEventListener('click', () => {
                    const isShut = wrap.style.maxHeight === '0px';
                    wrap.style.maxHeight = isShut ? '500px' : '0px';
                    wrap.style.opacity   = isShut ? '1'    : '0';
                    icon?.classList.toggle('rotate-180', !isShut);
                    if (lbl) lbl.textContent = isShut ? 'Réduire' : 'Afficher';
                });
            });
        });
    </script>

</x-layouts.client>
