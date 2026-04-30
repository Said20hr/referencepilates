@php use Illuminate\Support\Str; @endphp
<div class="container-fluid xl:pt-8 pb-40 min-h-screen" style="background:#f5f0eb;">
    <section class="py-6">

        {{-- Header --}}
        <div class="mb-8">
            <p class="rp-label mb-2">Bibliothèque</p>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Toutes les vidéos</h1>
            <p class="text-sm text-gray-500 leading-relaxed max-w-2xl">
                Vous verrez dans les génériques de certaines vidéos le nom <strong>« Excellence Pilates »</strong>.<br>
                Il s'agit bien de nous — nous avons simplement changé de nom pour <strong>Référence Pilates</strong>.
            </p>
        </div>

        {{-- ── Category filters ── --}}
        <div class="flex flex-wrap gap-3 mb-2">

            {{-- All --}}
            <button wire:click="filterByCategory"
                    class="group relative flex flex-col items-center gap-1.5 px-5 py-3 rounded-2xl
                           border-2 transition-all duration-200 cursor-pointer
                           {{ $category == null
                               ? 'bg-teal-600 border-teal-600 shadow-lg shadow-teal-100'
                               : 'bg-white border-gray-200 hover:border-teal-300 hover:shadow-md' }}">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center transition-colors duration-200
                             {{ $category == null ? 'bg-teal-500' : 'bg-gray-100 group-hover:bg-teal-50' }}">
                    {{-- grid --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $category == null ? 'text-white' : 'text-gray-500 group-hover:text-teal-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </span>
                <span class="text-xs font-bold whitespace-nowrap
                             {{ $category == null ? 'text-white' : 'text-gray-600 group-hover:text-teal-700' }}">
                    Tout
                </span>
                @if($category == null)
                    <span class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 bg-white rounded-full
                                 border-2 border-teal-600 flex items-center justify-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                    </span>
                @endif
            </button>

            @foreach($categories as $category_item)
                @if(!$category_item['hidden'])
                    @php
                        $isActive = $category && $category_item->id == $category->id;
                        $key      = Str::lower($category_item->name);
                    @endphp
                    <button wire:click="filterByCategory('{{ $category_item->id }}')"
                            class="group relative flex flex-col items-center gap-1.5 px-5 py-3 rounded-2xl
                                   border-2 transition-all duration-200 cursor-pointer
                                   {{ $isActive
                                       ? 'bg-teal-600 border-teal-600 shadow-lg shadow-teal-100'
                                       : 'bg-white border-gray-200 hover:border-teal-300 hover:shadow-md' }}">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center transition-colors duration-200
                                     {{ $isActive ? 'bg-teal-500' : 'bg-gray-100 group-hover:bg-teal-50' }}">

                            @if(Str::contains($key, 'débutant'))
                                {{-- leaf --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $isActive ? 'text-white' : 'text-gray-500 group-hover:text-teal-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3C7 3 3 7.5 3 12c0 2.5 1 4.5 2.5 6L12 21l6.5-3C20 16.5 21 14.5 21 12c0-4.5-4-9-9-9z"/>
                                </svg>
                            @elseif(Str::contains($key, 'intermédiaire'))
                                {{-- trending up --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $isActive ? 'text-white' : 'text-gray-500 group-hover:text-teal-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            @elseif(Str::contains($key, 'avancé'))
                                {{-- bolt/flash --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $isActive ? 'text-white' : 'text-gray-500 group-hover:text-teal-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            @elseif(Str::contains($key, 'maternité'))
                                {{-- heart --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $isActive ? 'text-white' : 'text-gray-500 group-hover:text-teal-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            @elseif(Str::contains($key, 'dos'))
                                {{-- user/body --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $isActive ? 'text-white' : 'text-gray-500 group-hover:text-teal-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            @elseif(Str::contains($key, 'respiration'))
                                {{-- cloud --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $isActive ? 'text-white' : 'text-gray-500 group-hover:text-teal-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                                </svg>
                            @else
                                {{-- play circle --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $isActive ? 'text-white' : 'text-gray-500 group-hover:text-teal-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            @endif

                        </span>
                        <span class="text-xs font-bold whitespace-nowrap
                                     {{ $isActive ? 'text-white' : 'text-gray-600 group-hover:text-teal-700' }}">
                            {{ $category_item->name }}
                        </span>
                        @if($isActive)
                            <span class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 bg-white rounded-full
                                         border-2 border-teal-600 flex items-center justify-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                            </span>
                        @endif
                    </button>
                @endif
            @endforeach
        </div>

        {{-- ── Subcategory filters ── --}}
        @if($category && $category->children()->count() > 0)
            <div class="mt-4 mb-4 p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">
                    Sous-catégories — {{ $category->name }}
                </p>
                <div class="flex flex-wrap gap-2">
                    @foreach($category->children as $subcat)
                        @if(!$subcat['hidden'])
                            @php $isActive = $subCategory && $subcat->id == $subCategory->id; @endphp
                            <button wire:click="filterBySubCategory('{{ $subcat->id }}')"
                                    class="flex items-center gap-2 px-4 py-2 rounded-xl border-2 text-xs font-bold
                                           transition-all duration-150
                                           {{ $isActive
                                               ? 'bg-teal-600 border-teal-600 text-white shadow-md shadow-teal-100'
                                               : 'bg-gray-50 border-gray-200 text-gray-600 hover:border-teal-300 hover:text-teal-700 hover:bg-teal-50' }}">
                                @if($isActive)
                                    {{-- checkmark --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @else
                                    {{-- chevron right --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                @endif
                                {{ $subcat->name }}
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ── Sub-subcategory filters ── --}}
        @if($subCategory && $subCategory->children()->count() > 0)
            <div class="mb-4 p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">
                    Niveaux — {{ $subCategory->name }}
                </p>
                <div class="flex flex-wrap gap-2">
                    @foreach($subCategory->children as $subSubCat)
                        @if(!$subSubCat['hidden'])
                            @php $isActive = $subSubCategory && $subSubCat->id == $subSubCategory->id; @endphp
                            <button wire:click="filterBySubSubCategory('{{ $subSubCat->id }}')"
                                    class="flex items-center gap-2 px-4 py-2 rounded-xl border-2 text-xs font-bold
                                           transition-all duration-150
                                           {{ $isActive
                                               ? 'bg-teal-600 border-teal-600 text-white shadow-md shadow-teal-100'
                                               : 'bg-gray-50 border-gray-200 text-gray-600 hover:border-teal-300 hover:text-teal-700 hover:bg-teal-50' }}">
                                @if($isActive)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                @endif
                                {{ $subSubCat->name }}
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Active filter breadcrumb --}}
        @if($category)
            <div class="flex items-center gap-2 mb-6 flex-wrap">
                <span class="text-xs text-gray-400 font-semibold uppercase tracking-widest">Filtre actif :</span>
                <span class="flex items-center gap-1.5 bg-teal-50 border border-teal-200
                             text-teal-700 text-xs font-bold px-3 py-1.5 rounded-full">
                    {{ $category->name }}
                    @if($subCategory)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                        {{ $subCategory->name }}
                    @endif
                    @if($subSubCategory)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                        {{ $subSubCategory->name }}
                    @endif
                </span>
                <button wire:click="filterByCategory"
                        class="flex items-center gap-1 text-xs font-bold text-red-400 hover:text-red-600
                               bg-red-50 hover:bg-red-100 border border-red-100 px-2.5 py-1.5 rounded-full
                               transition-colors duration-150">
                    {{-- X --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Effacer
                </button>
            </div>
        @endif

        {{-- Video grid --}}
        <div class="w-full py-4 mt-2">
            @if($videos && $videos->count() > 0)
                <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-6" wire:init="loadCourse">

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
                            @endphp

                            {{-- ── Video card ── --}}
                            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm
                                        hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col">

                                {{-- Thumbnail --}}
                                <a href="{{ route('dashboard.courses.show', $video->vimeo_link) }}"
                                   class="relative block overflow-hidden shrink-0">
                                    <img src="{{ asset('storage/' . $video->image) }}"
                                         alt="{{ $video->title }}"
                                         class="w-full aspect-video object-cover transition-transform duration-300 hover:scale-105">

                                    {{-- Top-left badge --}}
                                    @if($video->seen())
                                        <span class="absolute top-3 left-3 flex items-center gap-1.5
                                                     bg-black/60 backdrop-blur-sm text-white text-xs font-semibold
                                                     px-3 py-1.5 rounded-full">
                                            {{-- checkmark --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Déjà vue
                                        </span>
                                    @elseif($video->hot())
                                        <span class="absolute top-3 left-3 flex items-center gap-1.5
                                                     bg-black/60 backdrop-blur-sm text-white text-xs font-semibold
                                                     px-3 py-1.5 rounded-full">
                                            {{-- bolt --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                            Nouvelle
                                        </span>
                                    @endif

                                    {{-- Exclusive badge top-right --}}
                                    <span class="absolute top-3 right-3 flex items-center gap-1
                                                 bg-teal-600 text-white text-xs font-bold
                                                 px-2.5 py-1 rounded-full">
                                        {{-- star --}}
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                        </svg>
                                        Exclusif
                                    </span>

                                    {{-- Bottom gradient bar: level + duration --}}
                                    <div class="absolute bottom-0 inset-x-0 flex items-center gap-4 px-4 py-2.5
                                                bg-gradient-to-t from-black/70 to-transparent">
                                        @if($video->level)
                                            <span class="flex items-center gap-1.5 text-white text-xs font-semibold">
                                                {{-- bar chart --}}
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                                </svg>
                                                {{ $video->level }}
                                            </span>
                                        @endif
                                        <span class="flex items-center gap-1.5 text-white text-xs font-semibold">
                                            {{-- clock --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $video->duration }}
                                        </span>
                                    </div>
                                </a>

                                {{-- Content --}}
                                <div class="flex flex-col flex-1 px-5 pt-4 pb-5">
                                    <div class="text-base font-bold text-gray-900 leading-snug mb-2 line-clamp-2">
                                        {{ $video->title }}
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed line-clamp-3 mb-3 flex-1">
                                        {{ $excerpt }}
                                    </p>

                                    {{-- Views + level --}}
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center gap-1.5">
                                            {{-- eye --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span class="text-xs font-semibold text-gray-500">
                                                {{ number_format($video->views ?? 0) }} vues
                                            </span>
                                        </div>
                                        @if($video->level)
                                            <span class="text-xs font-bold text-teal-700 bg-teal-50
                                                         border border-teal-100 px-2.5 py-1 rounded-full">
                                                {{ $video->level }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- CTA --}}
                                    <a href="{{ route('dashboard.courses.show', $video->vimeo_link) }}"
                                       class="rp-btn rp-btn--outline rp-btn--full w-full">
                                        <span class="rp-btn__main">Voir la séance complète</span>
                                    </a>
                                </div>
                            </div>

                        @endforeach

                    @else
                        {{-- Skeleton loading --}}
                        @foreach(range(1, 6) as $i)
                            <div class="animate-pulse bg-white rounded-2xl border border-gray-100 overflow-hidden">
                                <div class="aspect-video bg-gray-200"></div>
                                <div class="px-5 py-4 space-y-3">
                                    <div class="h-4 bg-gray-200 rounded-lg w-3/4"></div>
                                    <div class="h-3 bg-gray-200 rounded-lg w-full"></div>
                                    <div class="h-3 bg-gray-200 rounded-lg w-2/3"></div>
                                    <div class="flex justify-between mt-1">
                                        <div class="h-3 bg-gray-200 rounded-lg w-16"></div>
                                        <div class="h-3 bg-gray-200 rounded-full w-16"></div>
                                    </div>
                                    <div class="h-12 bg-gray-200 rounded-xl w-full mt-3"></div>
                                </div>
                            </div>
                        @endforeach
                    @endisset

                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $videos->links() }}
                </div>

            @else
                {{-- Empty state --}}
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-teal-50 border border-teal-100
                                flex items-center justify-center mb-5">
                        {{-- video camera --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.069A1 1 0 0121 8.87v6.26a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-gray-800 mb-2">Aucune vidéo disponible</h3>
                    <p class="text-sm text-gray-500 max-w-xs leading-relaxed">
                        @if($category)
                            Aucune vidéo n'est disponible pour cette catégorie pour le moment.
                        @else
                            Aucune vidéo n'est disponible pour le moment. Revenez bientôt&nbsp;!
                        @endif
                    </p>
                    @if($category)
                        <button wire:click="filterByCategory"
                                class="mt-5 flex items-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700
                                       text-white text-xs font-bold rounded-xl transition-colors duration-150">
                            {{-- arrow left --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Voir toutes les vidéos
                        </button>
                    @endif
                </div>
            @endif
        </div>

    </section>
</div>
