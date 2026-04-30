<header class="sticky top-0 z-50 w-full" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid #f0f0f0;">
    <div class="flex items-center justify-between h-16 px-5 xl:px-10 gap-6 w-full">

        {{-- ── Left ── --}}
        @if(!request()->is('dashboard/courses/watch'))
            <div class="flex items-center gap-4 shrink-0">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('guest/img/logo/black.png') }}" alt="Référence Pilates" class="h-7 w-auto">
                </a>
                <button class="lg:hidden w-9 h-9 flex items-center justify-center rounded-xl text-gray-500
                           border border-gray-200 hover:border-teal-300 hover:text-teal-600 hover:bg-teal-50
                           transition-all duration-200"
                        uk-toggle="target: #wrapper ; cls: is-active">
                    <ion-icon name="menu-outline" class="text-lg"></ion-icon>
                </button>
            </div>
        @endif

        {{-- ── Search ── --}}
        <div class="flex-1 max-w-sm">
            @livewire('search')
        </div>

        {{-- ── Right ── --}}
        <div class="flex items-center gap-1 shrink-0">

            {{-- Nav pills --}}
            <div class="hidden lg:flex items-center gap-1 p-1 rounded-xl bg-gray-100 mr-3">
                <a href="{{ route('dashboard.courses.index') }}"
                   class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold
                          transition-all duration-200
                          {{ request()->is('dashboard/courses*')
                             ? 'bg-white text-teal-700 shadow-sm'
                             : 'text-gray-500 hover:text-gray-700' }}">
                    <ion-icon name="play-circle-outline" class="text-sm"></ion-icon>
                    Vidéos
                </a>
                <a href="{{ route('dashboard.calendar') }}"
                   class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold
                          transition-all duration-200
                          {{ request()->is('dashboard/calendar*')
                             ? 'bg-white text-teal-700 shadow-sm'
                             : 'text-gray-500 hover:text-gray-700' }}">
                    <ion-icon name="calendar-outline" class="text-sm"></ion-icon>
                    Calendrier
                </a>
                @if(auth()->user()->role_id == 2)
                    <a href="{{ route('dashboard.billing.index') }}"
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold
                          transition-all duration-200
                          {{ request()->is('dashboard/billing*')
                             ? 'bg-white text-teal-700 shadow-sm'
                             : 'text-gray-500 hover:text-gray-700' }}">
                        <ion-icon name="card-outline" class="text-sm"></ion-icon>
                        Abonnement
                    </a>
                @endif
            </div>

            {{-- Notifications --}}
            <div class="relative" x-data="{ open: false }" @click.away="open = false">
                <button @click="open = !open"
                        class="relative w-9 h-9 flex items-center justify-center rounded-xl
                               text-gray-500 hover:text-teal-600 hover:bg-teal-50
                               border border-transparent hover:border-teal-100
                               transition-all duration-200"
                        :class="open ? 'bg-teal-50 text-teal-600 border-teal-100' : ''">
                    <ion-icon name="notifications-outline" class="text-lg"></ion-icon>
                    @if(auth()->user()->unreadNotifications && auth()->user()->unreadNotifications->count() > 0)
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-teal-500 rounded-full ring-2 ring-white"></span>
                    @endif
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                     style="display:none; box-shadow: 0 8px 30px rgba(0,0,0,0.1);"
                     class="absolute right-0 mt-2 w-80 bg-white rounded-2xl border border-gray-100 overflow-hidden z-50">

                    <div class="flex items-center justify-between px-5 py-4">
                        <span class="text-sm font-bold text-gray-800">Notifications</span>
                        @if(auth()->user()->unreadNotifications && auth()->user()->unreadNotifications->count() > 0)
                            <span class="text-xs font-bold text-white bg-teal-500 px-2 py-0.5 rounded-full">
                                {{ auth()->user()->unreadNotifications->count() }} new
                            </span>
                        @endif
                    </div>

                    <div class="max-h-64 overflow-y-auto divide-y divide-gray-50">
                        @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $notification)
                            <a href="#"
                               class="flex items-start gap-3 px-5 py-3.5 hover:bg-gray-50 transition-colors duration-150
                                      {{ $notification->read_at ? '' : 'bg-teal-50/50' }}">
                                <span class="shrink-0 w-8 h-8 rounded-xl {{ $notification->read_at ? 'bg-gray-100' : 'bg-teal-100' }}
                                             flex items-center justify-center mt-0.5">
                                    <ion-icon name="notifications-outline"
                                              class="text-sm {{ $notification->read_at ? 'text-gray-400' : 'text-teal-600' }}">
                                    </ion-icon>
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
                                    <span class="w-2 h-2 rounded-full bg-teal-500 shrink-0 mt-1.5"></span>
                                @endif
                            </a>
                        @empty
                            <div class="flex flex-col items-center py-10 text-center">
                                <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                                    <ion-icon name="notifications-off-outline" class="text-2xl text-gray-300"></ion-icon>
                                </div>
                                <p class="text-xs font-bold text-gray-500">Tout est à jour</p>
                                <p class="text-xs text-gray-400 mt-0.5">Aucune notification pour l'instant</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="px-5 py-3 bg-gray-50 border-t border-gray-100">
                        <a href="#" class="flex items-center justify-between text-xs font-bold text-teal-600 hover:text-teal-700 transition-colors duration-150">
                            <span>Voir tout</span>
                            <ion-icon name="arrow-forward-outline" class="text-sm"></ion-icon>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Divider --}}
            <div class="w-px h-5 bg-gray-200 mx-2"></div>

            {{-- Profile --}}
            <div class="relative" x-data="{ open: false }" @click.away="open = false">
                <button @click="open = !open"
                        class="flex items-center gap-2.5 px-2 py-1.5 rounded-xl
                               border border-transparent hover:border-gray-200 hover:bg-gray-50
                               transition-all duration-200"
                        :class="open ? 'border-gray-200 bg-gray-50' : ''">
                    <div class="relative shrink-0">
                        <img src="{{ asset(auth()->user()->profile_photo_url) }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-8 h-8 rounded-xl object-cover">
                        <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-teal-500 rounded-full ring-2 ring-white"></span>
                    </div>
                    <div class="hidden sm:block text-left leading-none">
                        <p class="text-xs font-bold text-gray-800">
                            {{ auth()->user()->firstName ?? auth()->user()->name }}
                        </p>
                        <p class="text-xs mt-0.5 {{ auth()->user()->role_id == 1 ? 'text-gray-400' : 'text-teal-600 font-semibold' }}">
                            {{ auth()->user()->role_id == 1 ? 'Administrateur' : 'Membre' }}
                        </p>
                    </div>
                    <ion-icon name="chevron-down-outline"
                              class="text-gray-300 text-xs transition-transform duration-200 hidden sm:block"
                              :class="open ? 'rotate-180' : ''"></ion-icon>
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                     style="display:none; box-shadow: 0 8px 30px rgba(0,0,0,0.10);"
                     class="absolute right-0 mt-2 w-60 bg-white rounded-2xl border border-gray-100 overflow-hidden z-50">

                    {{-- Profile header --}}
                    <div class="px-4 py-4 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset(auth()->user()->profile_photo_url) }}"
                                 alt="{{ auth()->user()->name }}"
                                 class="w-10 h-10 rounded-xl object-cover shrink-0">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-400 truncate mt-0.5">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Menu items --}}
                    <div class="py-1.5">
                        @if(auth()->user()->role_id == 2)
                            <a href="{{ route('dashboard.courses.index') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-600
                                      hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                                <ion-icon name="play-circle-outline" class="text-base text-gray-400 shrink-0"></ion-icon>
                                Mes vidéos
                            </a>
                            <a href="{{ route('dashboard.billing.index') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-600
                                      hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                                <ion-icon name="card-outline" class="text-base text-gray-400 shrink-0"></ion-icon>
                                Mon abonnement
                            </a>
                            <a href="{{ route('dashboard.historique.index') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-600
                                      hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                                <ion-icon name="reader-outline" class="text-base text-gray-400 shrink-0"></ion-icon>
                                Mes factures
                            </a>
                        @else
                            <a href="{{ url('/') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-600
                                      hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                                <ion-icon name="globe-outline" class="text-base text-gray-400 shrink-0"></ion-icon>
                                Site public
                            </a>
                        @endif

                        <a href="{{ route('profile.show') }}"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-600
                                  hover:bg-gray-50 hover:text-teal-700 transition-colors duration-150">
                            <ion-icon name="settings-outline" class="text-base text-gray-400 shrink-0"></ion-icon>
                            Paramètres
                        </a>

                        <div class="mx-3 my-1 border-t border-gray-100"></div>

                        <form method="POST" action="{{ route('logout') }}" x-data>
                            @csrf
                            <a href="{{ route('logout') }}"
                               @click.prevent="$root.submit()"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-red-500
                                      hover:bg-red-50 hover:text-red-600 transition-colors duration-150">
                                <ion-icon name="log-out-outline" class="text-base shrink-0"></ion-icon>
                                Se déconnecter
                            </a>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</header>
