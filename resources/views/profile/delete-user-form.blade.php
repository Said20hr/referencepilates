<x-action-section>

    <x-slot name="title">
        Supprimer le compte
    </x-slot>

    <x-slot name="description">
        Suppression définitive de votre compte et de toutes vos données.
    </x-slot>

    <x-slot name="content">

        {{-- ── Danger warning ── --}}
        <div class="flex items-start gap-4 p-5 rounded-xl bg-red-50 border border-red-200 mb-6">
            <span class="shrink-0 w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </span>
            <div>
                <p class="text-sm font-bold text-red-700 mb-1">Action irréversible</p>
                <p class="text-sm text-red-600 leading-relaxed">
                    Une fois votre compte supprimé, toutes vos données, vidéos planifiées, messages et préférences seront définitivement effacés. Cette action ne peut pas être annulée.
                </p>
            </div>
        </div>

        {{-- ── What gets deleted ── --}}
        <div class="flex flex-col gap-2 py-6 border-b border-gray-100">
            <p class="rp-label mb-3">Ce qui sera supprimé</p>
            <ul class="flex flex-col gap-3">
                @foreach([
                    'Vos informations personnelles et votre profil',
                    'Votre historique de séances et planning',
                    'Vos messages avec les instructeurs',
                    'Votre abonnement et accès aux vidéos',
                ] as $item)
                    <li class="flex items-center gap-3">
                        <span class="shrink-0 w-6 h-6 rounded-full bg-red-100 border border-red-200
                                     flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                        <span class="text-sm text-gray-600 font-semibold">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- ── Delete button ── --}}
        <div class="pt-6">
            <button wire:click="confirmUserDeletion"
                    wire:loading.attr="disabled"
                    class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-red-500
                           bg-red-50 hover:bg-red-100 border border-red-200 rounded-xl
                           transition-colors duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Supprimer définitivement mon compte
            </button>
        </div>

        {{-- ══════════════════════════════════════════════
             CONFIRMATION MODAL
        ══════════════════════════════════════════════ --}}
        <x-dialog-modal wire:model.live="confirmingUserDeletion">

            <x-slot name="title">
                Confirmer la suppression du compte
            </x-slot>

            <x-slot name="content">

                <div class="flex items-start gap-3 p-4 rounded-xl bg-red-50 border border-red-200 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    <p class="text-sm text-red-700 font-semibold leading-relaxed">
                        Êtes-vous sûr de vouloir supprimer votre compte ? Toutes vos données seront définitivement perdues. Cette action est irréversible.
                    </p>
                </div>

                <div x-data="{}"
                     x-on:confirming-delete-user.window="setTimeout(() => $refs.password.focus(), 250)">
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2.5">
                        Confirmez avec votre mot de passe <span class="text-red-400">*</span>
                    </label>
                    <div class="relative">
                        <input type="password"
                               x-ref="password"
                               wire:model.live="password"
                               wire:keydown.enter="deleteUser"
                               placeholder="••••••••••••"
                               class="block w-full text-sm py-3 px-4 border border-red-200 rounded-xl
                                      text-gray-700 placeholder-gray-300 bg-white focus:outline-none
                                      focus:ring-2 focus:ring-red-400 focus:border-transparent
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
                    <button wire:click="$toggle('confirmingUserDeletion')"
                            wire:loading.attr="disabled"
                            class="px-5 py-2.5 text-sm font-bold text-gray-600 bg-gray-100
                                   hover:bg-gray-200 rounded-xl transition-colors duration-150">
                        Annuler
                    </button>
                    <button wire:click="deleteUser"
                            wire:loading.attr="disabled"
                            class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-white
                                   bg-red-600 hover:bg-red-700 rounded-xl transition-colors duration-150">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Supprimer définitivement
                    </button>
                </div>
            </x-slot>

        </x-dialog-modal>

    </x-slot>
</x-action-section>
