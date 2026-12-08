@php use Illuminate\Support\Str; @endphp

<div class="mx-auto px-6 xl:px-8 pt-12 pb-24">

    {{-- ══════════════════════════════════════════════
         HEADER
    ══════════════════════════════════════════════ --}}
    <div class="mb-8">
        <p class="rp-label mb-4">Vidéos Pilates</p>
        <h1 class="rp-heading rp-heading--sm mb-3">Toutes les séances</h1>
        <p class="rp-body-text max-w-2xl" style="font-size:15px;">
            Vous verrez dans les génériques de certaines vidéos le nom <strong class="font-semibold text-gray-800">« Excellence Pilates »</strong>.<br>
            Il s'agit bien de nous — nous avons simplement changé de nom pour <strong class="font-semibold text-gray-800">Référence Pilates</strong>.
        </p>
    </div>

    {{-- ══════════════════════════════════════════════
         FILTER TOGGLE BAR
    ══════════════════════════════════════════════ --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <button wire:click="toggleFilters"
                class="flex items-center gap-3 px-5 py-3 rounded-xl border-2 transition-all duration-200
                       {{ $filtersOpen
                           ? 'bg-teal-700 border-teal-700 text-white'
                           : 'bg-white border-gray-300 text-gray-800 hover:border-teal-400' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
            </svg>
            <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">
                Trouver une séance
                @if($activeFilterCount > 0)
                    <span class="ml-2 inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold
                                 {{ $filtersOpen ? 'bg-white text-teal-700' : 'bg-teal-700 text-white' }}">
                        {{ $activeFilterCount }}
                    </span>
                @endif
            </span>
            <svg class="w-4 h-4 transition-transform duration-200 {{ $filtersOpen ? 'rotate-180' : '' }}"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div class="flex items-center gap-3 ml-auto">
        <label class="flex items-center gap-2">
            <span class="hidden sm:inline whitespace-nowrap" style="font-family:var(--rp-body);font-size:14px;font-weight:600;color:#6b5a4d;">Trier par</span>
            <select wire:change="setSort($event.target.value)"
                    class="rounded-xl border-2 border-gray-300 bg-white py-2.5 pl-4 pr-10 text-gray-800 focus:border-gray-600 focus:ring-0"
                    style="font-family:var(--rp-body);font-size:14px;font-weight:700;">
                <option value="order" @selected($sort === 'order')>Recommandées</option>
                <option value="recent" @selected($sort === 'recent')>Plus récentes</option>
                <option value="popular" @selected($sort === 'popular')>Plus regardées</option>
                <option value="short" @selected($sort === 'short')>Plus courtes</option>
            </select>
        </label>

        @if($activeFilterCount > 0)
            <button wire:click="resetAllFilters"
                    class="flex items-center gap-2 px-4 py-3 rounded-xl border-2 border-red-300
                           bg-red-50 text-red-700 hover:bg-red-100 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span style="font-family:var(--rp-body);font-size:14px;font-weight:700;">Tout effacer</span>
            </button>
        @endif
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         COLLAPSIBLE FILTER PANEL — ONE GUIDED FLOW
    ══════════════════════════════════════════════ --}}
    <div class="{{ $filtersOpen ? 'block' : 'hidden' }} bg-white border-2 border-gray-200 rounded-2xl shadow-md mb-6 overflow-hidden">

        {{-- ── STEP 1: Catégorie ── --}}
        <div class="p-6 {{ ($category) ? 'border-b-2 border-gray-100' : '' }}">
            <div class="flex items-center gap-2 mb-4">
                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-[#322218] text-white text-xs font-bold shrink-0">1</span>
                <p style="font-family:var(--rp-display);font-size:13px;font-weight:500;letter-spacing:0.06em;color:#322218;">
                    Quel type de séance cherchez-vous ?
                </p>
            </div>

            <div class="flex flex-wrap gap-3">

                <button wire:click="filterByCategory"
                        class="inline-flex items-center gap-2.5 px-5 py-3 rounded-full border-2 transition-all duration-200
                               {{ $category == null
                                   ? 'bg-[#322218] border-[#322218] text-white shadow-md'
                                   : 'bg-white border-gray-300 text-gray-800 hover:border-[#322218]' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">Toutes les séances</span>
                </button>

                @foreach($categories as $category_item)
                    @if(!$category_item['hidden'])
                        @php
                            $isActive = $category && $category_item->id == $category->id;
                            $key      = Str::lower($category_item->name);

                            [$activeBg, $iconCls] = match(true) {
                                Str::contains($key, 'débutant')      => ['#1a7a4a', 'text-white'],
                                Str::contains($key, 'intermédiaire') => ['#c2540a', 'text-white'],
                                Str::contains($key, 'avancé')        => ['#b91c1c', 'text-white'],
                                Str::contains($key, 'maternité')     => ['#be185d', 'text-white'],
                                Str::contains($key, 'dos')           => ['#3d7b74', 'text-white'],
                                Str::contains($key, 'respiration')   => ['#1d4ed8', 'text-white'],
                                default                                => ['#6b4c38', 'text-white'],
                            };
                        @endphp

                        <button wire:click="filterByCategory('{{ $category_item->id }}')"
                                class="inline-flex items-center gap-2.5 px-5 py-3 rounded-full border-2 transition-all duration-200
                                       {{ $isActive ? 'text-white shadow-md' : 'bg-white border-gray-300 text-gray-800 hover:border-gray-500' }}"
                                style="{{ $isActive ? 'background:' . $activeBg . ';border-color:' . $activeBg . ';' : '' }}">
                            @if(Str::contains($key, 'débutant'))
                                <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-white' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3C7 3 3 7.5 3 12c0 2.5 1 4.5 2.5 6L12 21l6.5-3C20 16.5 21 14.5 21 12c0-4.5-4-9-9-9z"/></svg>
                            @elseif(Str::contains($key, 'intermédiaire'))
                                <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-white' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            @elseif(Str::contains($key, 'avancé'))
                                <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-white' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            @elseif(Str::contains($key, 'maternité'))
                                <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-white' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            @elseif(Str::contains($key, 'dos'))
                                <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-white' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            @elseif(Str::contains($key, 'respiration'))
                                <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-white' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                            @else
                                <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-white' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664zM21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                            <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">{{ $category_item->name }}</span>
                        </button>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- ── STEP 2: Niveau (sub-category), only shown once a category is picked ── --}}
        @if($category && $category->children()->count() > 0)
            <div class="p-6 bg-teal-50/40 {{ $subCategory ? 'border-b-2 border-gray-100' : '' }}">
                <div class="flex items-center gap-2 mb-4">
                    <span class="flex items-center justify-center w-6 h-6 rounded-full bg-teal-700 text-white text-xs font-bold shrink-0">2</span>
                    <p style="font-family:var(--rp-display);font-size:13px;font-weight:500;letter-spacing:0.06em;color:#1a4640;">
                        Précisez le niveau dans « {{ $category->name }} »
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    @foreach($category->children as $subcat)
                        @if(!$subcat['hidden'])
                            @php $isActive = $subCategory && $subcat->id == $subCategory->id; @endphp
                            <button wire:click="filterBySubCategory('{{ $subcat->id }}')"
                                    class="flex items-center gap-2 px-5 py-2.5 rounded-full border-2 transition-all duration-150
                                           {{ $isActive
                                               ? 'bg-teal-700 border-teal-700 text-white shadow-md'
                                               : 'bg-white border-gray-300 text-gray-800 hover:border-teal-500' }}">
                                @if($isActive)
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                @endif
                                <span style="font-family:var(--rp-body);font-size:14px;font-weight:700;">{{ $subcat->name }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ── STEP 3: Type de séance (sub-sub-category) ── --}}
        @if($subCategory && $subCategory->children()->count() > 0)
            <div class="p-6 bg-teal-50/70">
                <div class="flex items-center gap-2 mb-4">
                    <span class="flex items-center justify-center w-6 h-6 rounded-full bg-teal-800 text-white text-xs font-bold shrink-0">3</span>
                    <p style="font-family:var(--rp-display);font-size:13px;font-weight:500;letter-spacing:0.06em;color:#1a4640;">
                        Choisissez un type de séance dans « {{ $subCategory->name }} »
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    @foreach($subCategory->children as $subSubCat)
                        @if(!$subSubCat['hidden'])
                            @php $isActive = $subSubCategory && $subSubCat->id == $subSubCategory->id; @endphp
                            <button wire:click="filterBySubSubCategory('{{ $subSubCat->id }}')"
                                    class="flex items-center gap-2 px-5 py-2.5 rounded-full border-2 transition-all duration-150
                                           {{ $isActive
                                               ? 'bg-teal-800 border-teal-800 text-white shadow-md'
                                               : 'bg-white border-gray-300 text-gray-800 hover:border-teal-600' }}">
                                @if($isActive)
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                @endif
                                <span style="font-family:var(--rp-body);font-size:14px;font-weight:700;">{{ $subSubCat->name }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        <div class="h-2 bg-gray-50"></div>

        {{-- ── Avancement ── --}}
        <div class="p-6 border-t-2 border-gray-100">
            <p style="font-family:var(--rp-display);font-size:13px;font-weight:500;letter-spacing:0.06em;color:#322218;" class="mb-4">
                Où en êtes-vous ?
            </p>
            <div class="flex flex-wrap gap-3">
                <button wire:click="setSeenFilter('unseen')"
                        class="inline-flex items-center gap-2.5 px-5 py-3 rounded-full border-2 transition-all duration-200
                               {{ $seenFilter === 'unseen'
                                   ? 'bg-[#322218] border-[#322218] text-white shadow-md'
                                   : 'bg-white border-gray-300 text-gray-800 hover:border-gray-500' }}">
                    <span class="w-2.5 h-2.5 rounded-full border-2 border-current shrink-0"></span>
                    <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">Pas commencées</span>
                </button>

                <button wire:click="setSeenFilter('progress')"
                        class="inline-flex items-center gap-2.5 px-5 py-3 rounded-full border-2 transition-all duration-200
                               {{ $seenFilter === 'progress'
                                   ? 'bg-[#322218] border-[#322218] text-white shadow-md'
                                   : 'bg-white border-gray-300 text-gray-800 hover:border-gray-500' }}">
                    <span class="relative w-8 h-1.5 rounded-full bg-gray-200 overflow-hidden shrink-0"><span class="absolute inset-y-0 left-0 w-1/2 bg-red-600"></span></span>
                    <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">En cours</span>
                    @if($counts['progress'] > 0)
                        <span class="inline-flex items-center justify-center min-w-[1.5rem] h-6 px-1.5 rounded-full text-xs font-bold {{ $seenFilter === 'progress' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-700' }}">{{ $counts['progress'] }}</span>
                    @endif
                </button>

                <button wire:click="setSeenFilter('seen')"
                        class="inline-flex items-center gap-2.5 px-5 py-3 rounded-full border-2 transition-all duration-200
                               {{ $seenFilter === 'seen'
                                   ? 'bg-[#322218] border-[#322218] text-white shadow-md'
                                   : 'bg-white border-gray-300 text-gray-800 hover:border-gray-500' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">Vues</span>
                    @if($counts['seen'] > 0)
                        <span class="inline-flex items-center justify-center min-w-[1.5rem] h-6 px-1.5 rounded-full text-xs font-bold {{ $seenFilter === 'seen' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-700' }}">{{ $counts['seen'] }}</span>
                    @endif
                </button>

                <button wire:click="toggleNewOnly"
                        class="inline-flex items-center gap-2.5 px-5 py-3 rounded-full border-2 transition-all duration-200
                               {{ $newOnly
                                   ? 'bg-amber-600 border-amber-600 text-white shadow-md'
                                   : 'bg-white border-gray-300 text-gray-800 hover:border-amber-500' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">Nouvelles séances</span>
                </button>
            </div>
        </div>

        {{-- ── Durée ── --}}
        <div class="p-6 border-t-2 border-gray-100">
            <p style="font-family:var(--rp-display);font-size:13px;font-weight:500;letter-spacing:0.06em;color:#322218;" class="mb-4">
                Combien de temps avez-vous ?
            </p>
            <div class="flex flex-wrap gap-3">
                <button wire:click="setDurationFilter('short')"
                        class="inline-flex items-center gap-2.5 px-5 py-3 rounded-full border-2 transition-all duration-200
                               {{ $durationFilter === 'short'
                                   ? 'bg-[#322218] border-[#322218] text-white shadow-md'
                                   : 'bg-white border-gray-300 text-gray-800 hover:border-gray-600' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">Moins de 15 min</span>
                </button>

                <button wire:click="setDurationFilter('medium')"
                        class="inline-flex items-center gap-2.5 px-5 py-3 rounded-full border-2 transition-all duration-200
                               {{ $durationFilter === 'medium'
                                   ? 'bg-[#322218] border-[#322218] text-white shadow-md'
                                   : 'bg-white border-gray-300 text-gray-800 hover:border-gray-600' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">15 à 30 min</span>
                </button>

                <button wire:click="setDurationFilter('long')"
                        class="inline-flex items-center gap-2.5 px-5 py-3 rounded-full border-2 transition-all duration-200
                               {{ $durationFilter === 'long'
                                   ? 'bg-[#322218] border-[#322218] text-white shadow-md'
                                   : 'bg-white border-gray-300 text-gray-800 hover:border-gray-600' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span style="font-family:var(--rp-body);font-size:15px;font-weight:700;">Plus de 30 min</span>
                </button>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════
         ACTIVE FILTER BREADCRUMB
    ══════════════════════════════════════════════ --}}
    @if($category || $seenFilter || $durationFilter || $newOnly)
        <div class="flex items-center gap-3 mb-8 flex-wrap">
            <span style="font-family:var(--rp-body);font-size:14px;font-weight:600;color:#6b5a4d;">Vous cherchez :</span>

            @if($category)
                <span class="flex items-center gap-1.5 bg-[#322218] text-white px-4 py-2 rounded-full"
                      style="font-family:var(--rp-body);font-size:14px;font-weight:700;">
                    {{ $category->name }}
                    @if($subCategory)
                        <svg class="w-3 h-3 text-white/60 mx-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        {{ $subCategory->name }}
                    @endif
                    @if($subSubCategory)
                        <svg class="w-3 h-3 text-white/60 mx-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        {{ $subSubCategory->name }}
                    @endif
                </span>
            @endif

            @if($seenFilter)
                <span class="bg-gray-700 text-white px-4 py-2 rounded-full"
                      style="font-family:var(--rp-body);font-size:14px;font-weight:700;">
                    {{ match($seenFilter) { 'seen' => 'Vues', 'progress' => 'En cours', default => 'Pas commencées' } }}
                </span>
            @endif

            @if($newOnly)
                <span class="bg-amber-600 text-white px-4 py-2 rounded-full"
                      style="font-family:var(--rp-body);font-size:14px;font-weight:700;">
                    Nouvelles
                </span>
            @endif

            @if($durationFilter)
                <span class="bg-gray-700 text-white px-4 py-2 rounded-full"
                      style="font-family:var(--rp-body);font-size:14px;font-weight:700;">
                    {{ match($durationFilter) { 'short' => 'Moins de 15 min', 'medium' => '15 à 30 min', 'long' => 'Plus de 30 min', default => '' } }}
                </span>
            @endif
        </div>
    @endif

    {{-- ── Reminder of the chosen category's description (most precise level first) ── --}}
    @php
        $rpDescCat = collect([$subSubCategory, $subCategory, $category])->first(fn ($c) => $c && filled(trim(strip_tags((string) $c->description))));
    @endphp
    @if($rpDescCat)
        <div class="mb-8" style="display:flex;gap:16px;align-items:flex-start;padding:18px 22px;border-radius:18px;background:#fff;border:1px solid #ece4da;box-shadow:0 10px 30px -24px rgba(50,34,24,.5);">
            <span style="flex:none;width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:rgba(63,125,116,.12);color:#3f7d74;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            <div style="min-width:0;">
                <p style="font-family:var(--rp-body);font-size:11px;letter-spacing:.18em;text-transform:uppercase;font-weight:700;color:#3f7d74;margin-bottom:4px;">{{ $rpDescCat->name }}</p>
                <p style="font-family:var(--rp-body);font-size:14px;line-height:1.7;color:#5d534c;">{{ \Illuminate\Support\Str::limit(trim(strip_tags((string) $rpDescCat->description)), 420) }}</p>
            </div>
        </div>
    @endif

    {{-- ══════════════════════════════════════════════
         VIDEO GRID
    ══════════════════════════════════════════════ --}}
    <div class="w-full py-4 mt-2">
        @if($videos && $videos->count() > 0)
            <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-8" wire:init="loadCourse">

                @isset($data)
                    @foreach($videos as $video)
                        @php
                            $placeholders = [
                                'Une séance guidée pas à pas pour renforcer les muscles profonds et améliorer votre posture au quotidien.',
                                'Travaillez votre gainage, votre équilibre et la qualité de vos mouvements avec précision et bienveillance.',
                                'Des exercices ciblés pour développer la conscience corporelle, la respiration et la fluidité du geste.',
                                'Une pratique complète alliant concentration, contrôle et progression à votre propre rythme.',
                                'Renforcez votre centre, libérez les tensions et retrouvez un alignement durable grâce à la méthode Pilates.',
                            ];
                            $excerpt = $video->excerpt
                                ? Str::words($video->excerpt, 18)
                                : $placeholders[$video->id % count($placeholders)];
                            $watch     = $watches[$video->id] ?? null;
                            $state     = $watch?->state() ?? 'new';
                            $viewCount = (int) ($views[$video->id] ?? 0);
                        @endphp

                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm
                                    hover:shadow-lg hover:-translate-y-0.5
                                    transition-all duration-200 overflow-hidden flex flex-col group">

                            <a href="{{ route('dashboard.courses.show', $video->vimeo_link) }}"
                               class="relative block overflow-hidden shrink-0">
                                <img src="{{ asset('storage/' . $video->image) }}"
                                     alt="{{ $video->title }}"
                                     class="w-full aspect-video object-cover transition-transform duration-500 group-hover:scale-105
                                            @if($state === 'seen') brightness-[0.7] @else brightness-[0.9] @endif">

                                @if($state === 'seen')
                                    <span class="absolute top-3 left-3 flex items-center gap-1.5 bg-white text-gray-900 text-xs font-bold px-3 py-1.5 rounded-full shadow">
                                        <svg class="w-3.5 h-3.5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        Vu
                                    </span>
                                @elseif($state === 'progress')
                                    <span class="absolute top-3 left-3 flex items-center gap-1.5 bg-black/60 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        En cours · {{ $watch->progress }} %
                                    </span>
                                @elseif($video->hot())
                                    <span class="absolute top-3 left-3 flex items-center gap-1.5 bg-black/60 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full">
                                        <svg class="w-3.5 h-3.5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        Nouvelle
                                    </span>
                                @endif

                                <span class="absolute top-3 right-3 flex items-center gap-1 bg-teal-600 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                    Exclusif
                                </span>

                                <div class="absolute bottom-0 inset-x-0 flex items-center gap-4 px-4 py-3 bg-gradient-to-t from-black/75 to-transparent">
                                    @if($video->level)
                                        <span class="flex items-center gap-1.5 text-white text-xs font-semibold">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                            {{ $video->level }}
                                        </span>
                                    @endif
                                    <span class="flex items-center gap-1.5 text-white text-xs font-semibold">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $video->duration }}
                                    </span>
                                </div>

                                @if($state === 'progress')
                                    <div class="absolute bottom-0 inset-x-0 h-1 bg-white/30" role="progressbar"
                                         aria-valuenow="{{ $watch->progress }}" aria-valuemin="0" aria-valuemax="100"
                                         aria-label="Progression de la séance">
                                        <div class="h-full bg-red-600" style="width: {{ max(3, $watch->progress) }}%"></div>
                                    </div>
                                @endif
                            </a>

                            <div class="flex flex-col flex-1 px-6 pt-5 pb-6">
                                <h3 class="text-base font-bold text-gray-900 leading-snug mb-2 line-clamp-2">
                                    {{ $video->title }}
                                </h3>
                                <p class="text-sm text-gray-500 leading-relaxed line-clamp-3 mb-5 flex-1">
                                    {{ $excerpt }}
                                </p>
                                <div class="h-px bg-gray-100 mb-4"></div>
                                <div class="flex items-center justify-between gap-3 mb-5">
                                    <span class="flex items-center gap-1.5 text-xs font-semibold text-gray-500" title="Membres qui ont regardé cette séance">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        {{ number_format($viewCount, 0, ',', ' ') }} {{ $viewCount > 1 ? 'vues' : 'vue' }}
                                    </span>
                                    @if($video->level)
                                        <span class="text-xs font-bold text-teal-700 bg-teal-50 border border-teal-100 px-3 py-1 rounded-full">
                                            {{ $video->level }}
                                        </span>
                                    @endif
                                </div>
                                <a href="{{ route('dashboard.courses.show', $video->vimeo_link) }}"
                                   class="rp-btn rp-btn--outline rp-btn--full w-full">
                                    @if($state === 'seen')
                                        <span class="rp-btn__main">Revoir la séance</span>
                                    @elseif($state === 'progress')
                                        <span class="rp-btn__main">Reprendre la séance</span>
                                    @else
                                        <span class="rp-btn__main">Voir la séance complète</span>
                                    @endif
                                </a>
                            </div>
                        </div>

                    @endforeach

                @else
                    @foreach(range(1, 6) as $i)
                        <div class="animate-pulse bg-white rounded-2xl border border-gray-100 overflow-hidden">
                            <div class="aspect-video bg-gray-100"></div>
                            <div class="px-6 py-5 space-y-3">
                                <div class="h-4 bg-gray-100 rounded-lg w-3/4"></div>
                                <div class="h-3 bg-gray-100 rounded-lg w-full"></div>
                                <div class="h-3 bg-gray-100 rounded-lg w-2/3"></div>
                                <div class="h-px bg-gray-100 my-2"></div>
                                <div class="flex justify-between">
                                    <div class="h-3 bg-gray-100 rounded-lg w-16"></div>
                                    <div class="h-3 bg-gray-100 rounded-full w-16"></div>
                                </div>
                                <div class="h-12 bg-gray-100 rounded-xl w-full mt-2"></div>
                            </div>
                        </div>
                    @endforeach
                @endisset

            </div>

            <div class="mt-10">
                {{ $videos->links() }}
            </div>

        @else
            <div class="flex flex-col items-center justify-center py-24 text-center">
                <div class="w-16 h-16 rounded-2xl bg-teal-50 border border-teal-100 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.069A1 1 0 0121 8.87v6.26a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                    </svg>
                </div>
                <h3 class="rp-heading mb-3" style="font-size:17px;">Aucune vidéo disponible</h3>
                <p class="rp-body-text rp-body-text--sm max-w-xs mt-1" style="font-size:15px;">
                    @if($activeFilterCount > 0)
                        Aucune séance ne correspond à votre recherche actuelle.
                    @else
                        Aucune séance n'est disponible pour le moment. Revenez bientôt !
                    @endif
                </p>
                @if($activeFilterCount > 0)
                    <button wire:click="resetAllFilters" class="mt-6 rp-btn rp-btn--outline" style="padding:12px 28px;border-radius:12px;">
                        <span class="rp-btn__main">Recommencer la recherche</span>
                    </button>
                @endif
            </div>
        @endif
    </div>

</div>
