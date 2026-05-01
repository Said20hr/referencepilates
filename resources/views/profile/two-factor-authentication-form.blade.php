<x-action-section>

    <x-slot name="title">
        Authentification deux facteurs
    </x-slot>

    <x-slot name="description">
        Ajoutez une sécurité supplémentaire à votre compte en utilisant l'authentification à deux facteurs.
    </x-slot>

    <x-slot name="content">

        {{-- ── Status banner ── --}}
        @if ($this->enabled)
            <div class="flex items-center gap-3 px-5 py-4 mb-6 rounded-xl bg-teal-50 border border-teal-200">
                <span class="shrink-0 w-9 h-9 rounded-xl bg-teal-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-bold text-teal-700">
                        @if ($showingConfirmation)
                            Terminez l'activation de la double authentification.
                        @else
                            Double authentification activée.
                        @endif
                    </p>
                    <p class="text-xs text-teal-600 mt-0.5">Votre compte bénéficie d'une protection renforcée.</p>
                </div>
            </div>
        @else
            <div class="flex items-center gap-3 px-5 py-4 mb-6 rounded-xl bg-amber-50 border border-amber-200">
                <span class="shrink-0 w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-bold text-amber-700">Double authentification désactivée.</p>
                    <p class="text-xs text-amber-600 mt-0.5">Activez-la pour renforcer la sécurité de votre compte.</p>
                </div>
            </div>
        @endif

        {{-- ── Description ── --}}
        <div class="flex flex-col gap-2 py-6 border-b border-gray-100">
            <p class="rp-label mb-1">Comment ça fonctionne</p>
            <div class="flex items-start gap-3 p-4 rounded-xl bg-gray-50 border border-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Lorsque la double authentification est activée, un code sécurisé vous sera demandé à chaque connexion. Récupérez ce code depuis l'application <strong>Google Authenticator</strong> sur votre téléphone.
                </p>
            </div>
        </div>

        {{-- ── QR Code section ── --}}
        @if ($this->enabled && $showingQrCode)
            <div class="flex flex-col gap-4 py-6 border-b border-gray-100">
                <p class="rp-label mb-1">
                    @if ($showingConfirmation)
                        Étape 1 — Scannez le code QR
                    @else
                        Votre code QR d'authentification
                    @endif
                </p>

                <div class="flex items-start gap-3 p-4 rounded-xl bg-teal-50 border border-teal-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm text-teal-800 leading-relaxed font-semibold">
                        @if ($showingConfirmation)
                            Scannez le code QR avec votre application d'authentification, ou entrez la clé manuellement, puis saisissez le code OTP généré.
                        @else
                            Scannez ce code QR avec votre application Google Authenticator ou entrez la clé de configuration manuellement.
                        @endif
                    </p>
                </div>

                {{-- QR Code --}}
                <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-sm inline-flex">
                    {!! $this->user->twoFactorQrCodeSvg() !!}
                </div>

                {{-- Setup key --}}
                <div class="flex items-center gap-3 p-4 rounded-xl bg-gray-50 border border-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Clé de configuration</p>
                        <p class="text-sm font-mono font-bold text-gray-800">{{ decrypt($this->user->two_factor_secret) }}</p>
                    </div>
                </div>

                {{-- OTP confirmation field --}}
                @if ($showingConfirmation)
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2.5">
                            Code OTP <span class="text-red-400">*</span>
                        </label>
                        <input id="code" type="text" name="code"
                               inputmode="numeric" autofocus autocomplete="one-time-code"
                               wire:model.live="code"
                               wire:keydown.enter="confirmTwoFactorAuthentication"
                               placeholder="000 000"
                               class="block w-full sm:w-48 text-sm py-3 px-4 border border-gray-200 rounded-xl
                                      text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                      focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                      transition-colors duration-150 font-mono tracking-widest text-center"/>
                        <x-input-error for="code" class="mt-2" />
                    </div>
                @endif
            </div>
        @endif

        {{-- ── Recovery codes ── --}}
        @if ($this->enabled && $showingRecoveryCodes)
            <div class="flex flex-col gap-4 py-6 border-b border-gray-100">
                <p class="rp-label mb-1">Codes de récupération</p>

                <div class="flex items-start gap-3 p-4 rounded-xl bg-amber-50 border border-amber-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    <p class="text-sm text-amber-700 font-semibold leading-relaxed">
                        Conservez ces codes dans un gestionnaire de mots de passe sécurisé. Ils vous permettront de récupérer l'accès à votre compte si vous perdez votre appareil.
                    </p>
                </div>

                <div class="p-5 bg-gray-900 rounded-2xl grid grid-cols-2 gap-2">
                    @foreach (json_decode(decrypt($this->user->two_factor_recovery_codes), true) as $code)
                        <p class="font-mono text-sm text-teal-400 tracking-widest">{{ $code }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ── Actions ── --}}
        <div class="flex flex-wrap items-center gap-3 pt-6">
            @if (! $this->enabled)
                <x-confirms-password wire:then="enableTwoFactorAuthentication">
                    <button type="button" wire:loading.attr="disabled" class="rp-btn rp-btn--teal">
                        <span class="rp-btn__main">Activer la double authentification</span>
                    </button>
                </x-confirms-password>

            @else
                @if ($showingRecoveryCodes)
                    <x-confirms-password wire:then="regenerateRecoveryCodes">
                        <button type="button"
                                class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-gray-600
                                       bg-white border border-gray-200 hover:bg-gray-50 rounded-xl
                                       transition-colors duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Régénérer les codes
                        </button>
                    </x-confirms-password>

                @elseif ($showingConfirmation)
                    <x-confirms-password wire:then="confirmTwoFactorAuthentication">
                        <button type="button" wire:loading.attr="disabled" class="rp-btn rp-btn--teal">
                            <span class="rp-btn__main">Confirmer l'activation</span>
                        </button>
                    </x-confirms-password>

                @else
                    <x-confirms-password wire:then="showRecoveryCodes">
                        <button type="button"
                                class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-gray-600
                                       bg-white border border-gray-200 hover:bg-gray-50 rounded-xl
                                       transition-colors duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Voir les codes de récupération
                        </button>
                    </x-confirms-password>
                @endif

                {{-- Cancel / Disable --}}
                @if ($showingConfirmation)
                    <x-confirms-password wire:then="disableTwoFactorAuthentication">
                        <button type="button" wire:loading.attr="disabled"
                                class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-gray-500
                                       bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors duration-150">
                            Annuler
                        </button>
                    </x-confirms-password>
                @else
                    <x-confirms-password wire:then="disableTwoFactorAuthentication">
                        <button type="button" wire:loading.attr="disabled"
                                class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-red-500
                                       bg-red-50 hover:bg-red-100 border border-red-100 rounded-xl
                                       transition-colors duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                            Désactiver
                        </button>
                    </x-confirms-password>
                @endif
            @endif
        </div>

    </x-slot>
</x-action-section>
