<x-action-section>

    <x-slot name="title">
        Sessions actives
    </x-slot>

    <x-slot name="description">
        Gérez et déconnectez vos sessions actives sur d'autres navigateurs et appareils.
    </x-slot>

    <x-slot name="content">

        {{-- ── Info banner ── --}}
        <div class="flex items-start gap-3 p-4 rounded-xl bg-amber-50 border border-amber-100 mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm text-amber-700 font-semibold leading-relaxed">
                Si vous pensez que votre compte a été compromis, déconnectez toutes les autres sessions et mettez à jour votre mot de passe immédiatement.
            </p>
        </div>

        {{-- ── Session list ── --}}
        @if (count($this->sessions) > 0)
            <div class="flex flex-col gap-2 py-6 border-b border-gray-100">
                <p class="rp-label mb-3">Appareils connectés</p>
                <div class="flex flex-col gap-3">
                    @foreach ($this->sessions as $session)
                        <div class="flex items-center gap-4 p-4 rounded-xl border
                                    {{ $session->is_current_device
                                        ? 'bg-teal-50 border-teal-100'
                                        : 'bg-gray-50 border-gray-100' }}">

                            {{-- Device icon --}}
                            <span class="shrink-0 w-11 h-11 rounded-xl flex items-center justify-center
                                         {{ $session->is_current_device
                                             ? 'bg-teal-100 border border-teal-200'
                                             : 'bg-gray-100 border border-gray-200' }}">
                                @if ($session->agent->isDesktop())
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $session->is_current_device ? 'text-teal-600' : 'text-gray-500' }}"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $session->is_current_device ? 'text-teal-600' : 'text-gray-500' }}"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                @endif
                            </span>

                            {{-- Session info --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold {{ $session->is_current_device ? 'text-teal-800' : 'text-gray-800' }}">
                                    {{ $session->agent->platform() ?: 'Plateforme inconnue' }}
                                    —
                                    {{ $session->agent->browser() ?: 'Navigateur inconnu' }}
                                </p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs {{ $session->is_current_device ? 'text-teal-600' : 'text-gray-400' }} font-semibold">
                                        {{ $session->ip_address }}
                                    </span>
                                    <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                    @if ($session->is_current_device)
                                        <span class="text-xs font-bold text-teal-600">Cet appareil</span>
                                    @else
                                        <span class="text-xs text-gray-400">Dernière activité : {{ $session->last_active }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Current badge --}}
                            @if ($session->is_current_device)
                                <span class="shrink-0 flex items-center gap-1.5 text-xs font-bold
                                             bg-teal-100 border border-teal-200 text-teal-700
                                             px-3 py-1 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Actif
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ── Action ── --}}
        <div class="flex items-center gap-4 pt-6">
            <button wire:click="confirmLogout"
                    wire:loading.attr="disabled"
                    class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-white
                           bg-[#322218] hover:bg-[#1e160f] rounded-xl transition-colors duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Déconnecter les autres sessions
            </button>

            <x-action-message class="text-sm font-semibold text-teal-600" on="loggedOut">
                ✓ Sessions déconnectées.
            </x-action-message>
        </div>

        {{-- ══════════════════════════════════════════════
             CONFIRMATION MODAL
        ══════════════════════════════════════════════ --}}
        <x-dialog-modal wire:model.live="confirmingLogout">

            <x-slot name="title">
                Déconnecter les autres sessions
            </x-slot>

            <x-slot name="content">

                <div class="flex items-start gap-3 p-4 rounded-xl bg-amber-50 border border-amber-100 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm text-amber-700 font-semibold leading-relaxed">
                        Entrez votre mot de passe pour confirmer la déconnexion de toutes vos autres sessions sur tous vos appareils.
                    </p>
                </div>

                <div x-data="{}"
                     x-on:confirming-logout-other-browser-sessions.window="setTimeout(() => $refs.password.focus(), 250)">
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2.5">
                        Votre mot de passe <span class="text-red-400">*</span>
                    </label>
                    <div class="relative">
                        <input type="password"
                               x-ref="password"
                               wire:model.live="password"
                               wire:keydown.enter="logoutOtherBrowserSessions"
                               placeholder="••••••••••••"
                               class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                      text-gray-700 placeholder-gray-300 bg-white focus:outline-none
                                      focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                      transition-colors duration-150"/>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-300"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <x-input-error for="password" class="mt-2" />
                </div>

            </x-slot>

            <x-slot name="footer">
                <div class="flex items-center justify-end gap-3">
                    <button wire:click="$toggle('confirmingLogout')"
                            wire:loading.attr="disabled"
                            class="px-5 py-2.5 text-sm font-bold text-gray-600 bg-gray-100
                                   hover:bg-gray-200 rounded-xl transition-colors duration-150">
                        Annuler
                    </button>
                    <button wire:click="logoutOtherBrowserSessions"
                            wire:loading.attr="disabled"
                            class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-white
                                   bg-[#322218] hover:bg-[#1e160f] rounded-xl transition-colors duration-150">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Confirmer la déconnexion
                    </button>
                </div>
            </x-slot>

        </x-dialog-modal>

    </x-slot>
</x-action-section>
