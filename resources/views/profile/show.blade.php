<x-layouts.client>
    <div class="min-h-screen pb-40" style="background:#f5f0eb;">
        <div class="container xl:px-12 px-6 pt-12 pb-24">

            {{-- ══════════════════════════════════════════════
                 HEADER
            ══════════════════════════════════════════════ --}}
            <div class="mb-10">
                <p class="rp-label mb-2">Compte</p>
                <h1 class="rp-heading rp-heading--sm mb-4">Paramètres de profil</h1>
                <p class="rp-body-text">
                    Gérez vos informations personnelles, votre mot de passe et la sécurité de votre compte.
                </p>
                <div class="rp-rule mt-8"></div>
            </div>

            <div x-data="{ item: window.location.hash ? window.location.hash.substring(1) : 'general' }">

                {{-- ══════════════════════════════════════════════
                     TAB NAV
                ══════════════════════════════════════════════ --}}
                <div class="flex flex-wrap gap-2 mb-10">

                    <button @click.prevent="item = 'general'; window.location.hash = 'general'"
                            :class="item === 'general'
                                ? 'bg-[#322218] border-[#322218] text-white shadow-lg'
                                : 'bg-white border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50'"
                            class="relative inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full border-2
                                   text-sm font-bold transition-all duration-200 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Informations générales
                        <span x-show="item === 'general'"
                              class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-[#f5a623] rounded-full border-2 border-white shadow"></span>
                    </button>

                    @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                        <button @click.prevent="item = 'password'; window.location.hash = 'password'"
                                :class="item === 'password'
                                    ? 'bg-[#322218] border-[#322218] text-white shadow-lg'
                                    : 'bg-white border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50'"
                                class="relative inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full border-2
                                       text-sm font-bold transition-all duration-200 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Mot de passe
                            <span x-show="item === 'password'"
                                  class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-[#f5a623] rounded-full border-2 border-white shadow"></span>
                        </button>
                    @endif

                    @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                        <button @click.prevent="item = '2fa'; window.location.hash = '2fa'"
                                :class="item === '2fa'
                                    ? 'bg-[#322218] border-[#322218] text-white shadow-lg'
                                    : 'bg-white border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50'"
                                class="relative inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full border-2
                                       text-sm font-bold transition-all duration-200 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Double authentification
                            <span x-show="item === '2fa'"
                                  class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-[#f5a623] rounded-full border-2 border-white shadow"></span>
                        </button>
                    @endif

                    <button @click.prevent="item = 'sessions'; window.location.hash = 'sessions'"
                            :class="item === 'sessions'
                                ? 'bg-[#322218] border-[#322218] text-white shadow-lg'
                                : 'bg-white border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50'"
                            class="relative inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full border-2
                                   text-sm font-bold transition-all duration-200 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Sessions
                        <span x-show="item === 'sessions'"
                              class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-[#f5a623] rounded-full border-2 border-white shadow"></span>
                    </button>

                    @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                        <button @click.prevent="item = 'account'; window.location.hash = 'account'"
                                :class="item === 'account'
                                    ? 'bg-red-600 border-red-600 text-white shadow-lg'
                                    : 'bg-white border-red-200 text-red-500 hover:border-red-300 hover:bg-red-50'"
                                class="relative inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full border-2
                                       text-sm font-bold transition-all duration-200 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Préférences compte
                            <span x-show="item === 'account'"
                                  class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-red-400 rounded-full border-2 border-white shadow"></span>
                        </button>
                    @endif

                </div>

                {{-- ══════════════════════════════════════════════
                     TAB PANELS
                ══════════════════════════════════════════════ --}}

                {{-- General --}}
                <div x-show="item === 'general'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     style="display:none;">
                    @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                        @livewire('profile.update-profile-information-form')
                    @endif
                </div>

                {{-- Password --}}
                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                    <div x-show="item === 'password'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         style="display:none;">
                        @livewire('profile.update-password-form')
                    </div>
                @endif

                {{-- 2FA --}}
                @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                    <div x-show="item === '2fa'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         style="display:none;">
                        @livewire('profile.two-factor-authentication-form')
                    </div>
                @endif

                {{-- Sessions --}}
                <div x-show="item === 'sessions'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     style="display:none;">
                    @livewire('profile.logout-other-browser-sessions-form')
                </div>

                {{-- Account / Delete --}}
                @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                    <div x-show="item === 'account'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         style="display:none;">
                        @livewire('profile.delete-user-form')
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-layouts.client>
