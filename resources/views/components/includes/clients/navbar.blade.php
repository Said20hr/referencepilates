<header class="sticky top-0 z-50 w-full"
        style="background: rgba(245,240,235,0.97); backdrop-filter: blur(12px); border-bottom: 1px solid #e8e0d8;">

    @php
        $user        = auth()->user();
        $isAdmin     = $user->role_id === 1;
        $headerPlan  = \App\Models\Plan::first();

        $hasVip = $user->vip > 0 &&
                  $user->vip > \Carbon\Carbon::parse($user->created_at)->diffInDays(now());

        $hasAccess = $isAdmin
                  || $hasVip
                  || ($headerPlan && Blade::check('StripeSubscribe', $headerPlan));
    @endphp

    {{-- Phones: the search box has its own line under the logo and the buttons, so nothing goes past the screen. --}}
    <div class="flex flex-wrap sm:flex-nowrap items-center justify-between min-h-16 px-3 sm:px-5 xl:px-12 py-2 sm:py-0 gap-x-2 gap-y-2 sm:gap-4 w-full">

        {{-- ══════════════════════════════════════════════
             LEFT — Logo + mobile toggle
        ══════════════════════════════════════════════ --}}
        @if(!request()->is('dashboard/courses/watch'))
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('guest/img/logo/black.png') }}"
                         alt="Référence Pilates"
                         class="h-6 sm:h-7 w-auto">
                </a>
                <button type="button" aria-label="Ouvrir le menu" class="lg:hidden w-9 h-9 flex items-center justify-center rounded-xl text-gray-500
                               border border-gray-200 bg-white hover:border-teal-300 hover:text-teal-600 hover:bg-teal-50
                               transition-all duration-200"
                        uk-toggle="target: #wrapper ; cls: is-active">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        @endif

        {{-- ══════════════════════════════════════════════
             CENTER — Search
        ══════════════════════════════════════════════ --}}
        <div class="order-last basis-full sm:order-none sm:basis-0 sm:flex-1 max-w-2xl sm:ml-4 lg:ml-12">
            @livewire('search')
        </div>

        {{-- ══════════════════════════════════════════════
             RIGHT — Nav + Notifications + Profile
        ══════════════════════════════════════════════ --}}
        <div class="flex items-center gap-1.5 shrink-0">

            {{-- ── Nav pills ── --}}
            <nav class="hidden lg:flex items-center gap-1 p-1 rounded-xl bg-white border border-gray-200 mr-2">

                @if($hasAccess)
                    <a href="{{ route('dashboard.courses.index') }}"
                       class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold
                              transition-all duration-200
                              {{ request()->is('dashboard/courses*')
                                 ? 'bg-[#322218] text-white shadow-sm'
                                 : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Vidéos
                    </a>

                    <a href="{{ route('dashboard.calendar') }}"
                       class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold
                              transition-all duration-200
                              {{ request()->is('dashboard/calendar*')
                                 ? 'bg-[#322218] text-white shadow-sm'
                                 : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Programme
                    </a>
                @endif

                {{-- Abonnement always visible for regular users --}}
                @if(!$isAdmin)
                    <a href="{{ route('dashboard.billing.index') }}"
                       class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold
                              transition-all duration-200
                              {{ request()->is('dashboard/billing*')
                                 ? 'bg-[#322218] text-white shadow-sm'
                                 : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        Abonnement
                        @if(!$hasAccess)
                            <span class="w-2 h-2 rounded-full bg-amber-400 ml-0.5"></span>
                        @endif
                    </a>
                @endif

            </nav>

            {{-- ── Admin shortcut to the admin area ── --}}
            @if($isAdmin)
                <a href="{{ url('/admin') }}"
                   title="Espace admin"
                   class="flex items-center gap-1.5 h-9 px-3 rounded-xl text-xs font-bold text-white mr-1 transition-opacity duration-200 hover:opacity-90"
                   style="background:#3f7d74;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span class="hidden sm:inline">Espace admin</span>
                </a>
            @endif

            {{-- ── Dark mode ── --}}
            <button type="button" onclick="window.rpToggleTheme()"
                    class="rp-theme-toggle w-9 h-9 flex items-center justify-center rounded-xl bg-white
                           border border-gray-200 text-gray-500 hover:border-teal-200 hover:text-teal-600 hover:bg-teal-50
                           transition-all duration-200"
                    aria-label="Activer ou désactiver le mode sombre" title="Mode sombre">
                <svg class="rp-theme-moon w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                <svg class="rp-theme-sun w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>

            {{-- ── Notifications ── --}}
            <div class="relative" x-data="{ open: false }" @click.away="open = false">
                <button @click="open = !open"
                        class="relative w-9 h-9 flex items-center justify-center rounded-xl bg-white
                               border border-gray-200 text-gray-500
                               hover:border-teal-200 hover:text-teal-600 hover:bg-teal-50
                               transition-all duration-200"
                        :class="open ? '!bg-teal-50 !text-teal-600 !border-teal-200' : ''">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if($user->unreadNotifications && $user->unreadNotifications->count() > 0)
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-teal-500 rounded-full ring-2 ring-white"></span>
                    @endif
                </button>

                {{-- Notification dropdown --}}
                <div x-show="open"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                     style="display:none; box-shadow: 0 12px 40px rgba(0,0,0,0.10);"
                     class="fixed left-3 right-3 top-14 sm:absolute sm:left-auto sm:right-0 sm:top-full mt-2 sm:w-80 bg-white rounded-2xl border border-gray-100 overflow-hidden z-50">

                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                        <span class="text-sm font-bold text-gray-800">Notifications</span>
                        @if($user->unreadNotifications && $user->unreadNotifications->count() > 0)
                            <span class="text-xs font-bold text-white bg-teal-500 px-2.5 py-1 rounded-full">
                                {{ $user->unreadNotifications->count() }} nouvelle{{ $user->unreadNotifications->count() > 1 ? 's' : '' }}
                            </span>
                        @endif
                    </div>

                    <div class="max-h-64 overflow-y-auto divide-y divide-gray-50">
                        @forelse($user->notifications()->latest()->take(5)->get() as $notification)
                            <a href="#"
                               class="flex items-start gap-3 px-5 py-3.5 transition-colors duration-150
                                      {{ $notification->read_at ? 'hover:bg-gray-50' : 'bg-teal-50/60 hover:bg-teal-50' }}">
                                <span class="shrink-0 w-8 h-8 rounded-xl flex items-center justify-center mt-0.5
                                             {{ $notification->read_at ? 'bg-gray-100' : 'bg-teal-100' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-4 h-4 {{ $notification->read_at ? 'text-gray-400' : 'text-teal-600' }}"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-700 leading-snug">
                                        {{ $notification->data['message'] ?? 'Nouvelle notification' }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                @if(!$notification->read_at)
                                    <span class="w-2 h-2 rounded-full bg-teal-500 shrink-0 mt-2"></span>
                                @endif
                            </a>
                        @empty
                            <div class="flex flex-col items-center py-10 px-6 text-center">
                                <div class="w-12 h-12 rounded-2xl bg-gray-50 border border-gray-100 flex items-center justify-center mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                </div>
                                <p class="text-xs font-bold text-gray-500">Tout est à jour</p>
                                <p class="text-xs text-gray-400 mt-0.5">Aucune notification pour l'instant</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
                        <a href="#"
                           class="flex items-center justify-between text-xs font-bold text-teal-600
                                  hover:text-teal-700 transition-colors duration-150">
                            <span>Voir toutes les notifications</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- ── Divider ── --}}
            <div class="hidden sm:block w-px h-5 bg-gray-200 mx-1"></div>

            {{-- ── Profile ── --}}
            <div class="relative" x-data="{ open: false }" @click.away="open = false">
                <button @click="open = !open"
                        class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl bg-white
                               border border-gray-200 hover:border-gray-300 hover:bg-gray-50
                               transition-all duration-200"
                        :class="open ? '!border-gray-300 !bg-gray-50' : ''">
                    <div class="relative shrink-0">
                        <img src="{{ asset($user->profile_photo_url) }}"
                             alt="{{ $user->name }}"
                             class="w-7 h-7 rounded-lg object-cover">
                        <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-teal-500 rounded-full ring-2 ring-white"></span>
                    </div>
                    <div class="hidden sm:block text-left leading-none">
                        <p class="text-xs font-bold text-gray-800">
                            {{ $user->firstName ?? $user->name }}
                        </p>
                        <p class="text-xs mt-0.5 {{ $isAdmin ? 'text-gray-400' : 'text-teal-600 font-semibold' }}">
                            {{ $isAdmin ? 'Administrateur' : 'Membre' }}
                        </p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-3 h-3 text-gray-400 hidden sm:block transition-transform duration-200"
                         :class="open ? 'rotate-180' : ''"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                {{-- Profile dropdown --}}
                <div x-show="open"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                     style="display:none; box-shadow: 0 12px 40px rgba(0,0,0,0.10);"
                     class="absolute right-0 mt-2 w-64 bg-white rounded-2xl border border-gray-100 overflow-hidden z-50">

                    {{-- Profile header --}}
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <div class="flex items-center gap-3">
                            <div class="relative shrink-0">
                                <img src="{{ asset($user->profile_photo_url) }}"
                                     alt="{{ $user->name }}"
                                     class="w-11 h-11 rounded-xl object-cover border border-gray-200">
                                <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-teal-500 rounded-full ring-2 ring-white"></span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-gray-900 truncate">{{ $user->name }}</p>
                                <p class="text-xs text-gray-400 truncate mt-0.5">{{ $user->email }}</p>
                                <span class="inline-flex items-center gap-1 mt-1.5 text-xs font-bold
                                             {{ $isAdmin
                                                ? 'text-gray-500 bg-gray-100 border-gray-200'
                                                : 'text-teal-700 bg-teal-50 border-teal-100' }}
                                             px-2 py-0.5 rounded-full border">
                                    {{ $isAdmin ? 'Administrateur' : 'Membre' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Dropdown menu items --}}
                    <div class="py-2">
                        @if($isAdmin)
                            <a href="{{ url('/admin') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-gray-600
                                      hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                Espace admin
                            </a>
                            <a href="{{ url('/') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-gray-600
                                      hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                                </svg>
                                Site public
                            </a>
                        @else
                            @if($hasAccess)
                                <a href="{{ route('dashboard.courses.index') }}"
                                   class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-gray-600
                                          hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664zM21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Vidéos
                                </a>

                                <a href="{{ route('dashboard.historique.index') }}"
                                   class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-gray-600
                                          hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Historique de paiements
                                </a>
                            @endif

                            <a href="{{ route('dashboard.billing.index') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-gray-600
                                      hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                Mon abonnement
                                @if(!$hasAccess)
                                    <span class="ml-auto w-2 h-2 rounded-full bg-amber-400"></span>
                                @endif
                            </a>
                        @endif

                        <a href="{{ route('profile.show') }}"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-gray-600
                                  hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Paramètres du profil
                        </a>

                        <div class="mx-4 my-1.5 h-px bg-gray-100"></div>

                        <form method="POST" action="{{ route('logout') }}" x-data>
                            @csrf
                            <a href="{{ route('logout') }}"
                               @click.prevent="$root.submit()"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-red-500
                                      hover:bg-red-50 hover:text-red-600 transition-colors duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Se déconnecter
                            </a>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</header>
