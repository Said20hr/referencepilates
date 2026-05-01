<x-form-section submit="updatePassword">

    <x-slot name="title">
        Modifier le mot de passe
    </x-slot>

    <x-slot name="description">
        Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester en sécurité.
    </x-slot>

    <x-slot name="form">

        {{-- ── Security tip ── --}}
        <div class="flex items-start gap-3 p-4 rounded-xl bg-amber-50 border border-amber-100 mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-xs text-amber-700 font-semibold leading-relaxed">
                Utilisez au moins 8 caractères, en mélangeant lettres majuscules, minuscules, chiffres et symboles.
            </p>
        </div>

        {{-- ── Current password ── --}}
        <div class="flex flex-col gap-2 py-6 border-b border-gray-100">
            <p class="rp-label mb-1">Mot de passe actuel</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Mot de passe actuel <span class="text-red-400">*</span>
                    </label>
                    <div class="relative">
                        <input id="current_password" type="password"
                               wire:model.live="state.current_password"
                               autocomplete="current-password"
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
                    <x-input-error for="current_password" class="mt-2" />
                </div>
            </div>
        </div>

        {{-- ── New password ── --}}
        <div class="flex flex-col gap-2 py-6">
            <p class="rp-label mb-1">Nouveau mot de passe</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Nouveau mot de passe <span class="text-red-400">*</span>
                    </label>
                    <div class="relative">
                        <input id="password2" type="password"
                               wire:model.live="state.password"
                               autocomplete="new-password"
                               placeholder="••••••••••••"
                               class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                      text-gray-700 placeholder-gray-300 bg-white focus:outline-none
                                      focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                      transition-colors duration-150"/>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-300"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <x-input-error for="password" class="mt-2" />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Confirmer le mot de passe <span class="text-red-400">*</span>
                    </label>
                    <div class="relative">
                        <input id="password_confirmation" type="password"
                               wire:model.live="state.password_confirmation"
                               autocomplete="new-password"
                               placeholder="••••••••••••"
                               class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                      text-gray-700 placeholder-gray-300 bg-white focus:outline-none
                                      focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                      transition-colors duration-150"/>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-300"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <x-input-error for="password_confirmation" class="mt-2" />
                </div>
            </div>
        </div>

    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3 text-sm font-semibold text-teal-600" on="saved">
            ✓ Mot de passe mis à jour.
        </x-action-message>

        <button type="submit" class="rp-btn rp-btn--teal">
            <span class="rp-btn__main">Mettre à jour le mot de passe</span>
        </button>
    </x-slot>

</x-form-section>
