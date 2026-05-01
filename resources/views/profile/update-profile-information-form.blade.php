<x-form-section submit="updateProfileInformation">

    <x-slot name="title">
        Informations de profil
    </x-slot>

    <x-slot name="description">
        Mettez à jour les informations de votre compte et votre adresse email.
    </x-slot>

    <x-slot name="form">

        {{-- ── Nom ── --}}
        <div class="flex flex-col gap-2 py-6 border-b border-gray-100">
            <p class="rp-label mb-1">Nom complet</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Nom <span class="text-red-400">*</span>
                    </label>
                    <input id="firstName" type="text"
                           wire:model.live="state.firstName"
                           autocomplete="firstName"
                           placeholder="Dupont"
                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                  text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                  transition-colors duration-150"/>
                    <x-input-error for="firstName" class="mt-2" />
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Prénom <span class="text-red-400">*</span>
                    </label>
                    <input id="lastName" type="text"
                           wire:model.live="state.lastName"
                           placeholder="Jean"
                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                  text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                  transition-colors duration-150"/>
                    <x-input-error for="lastName" class="mt-2" />
                </div>
            </div>
        </div>

        {{-- ── Contact ── --}}
        <div class="flex flex-col gap-2 py-6 border-b border-gray-100">
            <p class="rp-label mb-1">Informations de contact</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Adresse email
                    </label>
                    <div class="relative">
                        <input id="email" type="email"
                               wire:model.live="state.email"
                               autocomplete="email"
                               placeholder="jean@exemple.com"
                               readonly
                               class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                      text-gray-400 placeholder-gray-300 bg-gray-50 cursor-not-allowed
                                      focus:outline-none transition-colors duration-150 pr-10"/>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-300"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <p class="mt-1.5 text-xs text-gray-400">L'email ne peut pas être modifié.</p>
                    <x-input-error for="email" class="mt-2" />
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Téléphone
                    </label>
                    <input id="phone" type="text"
                           wire:model.live="state.phone"
                           autocomplete="phone"
                           placeholder="06 00 00 00 00"
                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                  text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                  transition-colors duration-150"/>
                    <x-input-error for="phone" class="mt-2" />
                </div>
            </div>
        </div>

        {{-- ── Date de naissance ── --}}
        <div class="flex flex-col gap-2 py-6">
            <p class="rp-label mb-1">Informations personnelles</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Date de naissance
                    </label>
                    <input id="birth_date" type="date"
                           wire:model.live="state.birth_date"
                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                  text-gray-700 bg-white focus:outline-none
                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                  transition-colors duration-150"/>
                    <x-input-error for="birth_date" class="mt-2" />
                </div>
            </div>
        </div>

    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3 text-sm font-semibold text-teal-600" on="saved">
            ✓ Enregistré avec succès.
        </x-action-message>

        <button type="submit"
                wire:loading.attr="disabled"
                wire:target="photo"
                class="rp-btn rp-btn--teal">
            <span class="rp-btn__main">Enregistrer les modifications</span>
        </button>
    </x-slot>

</x-form-section>
