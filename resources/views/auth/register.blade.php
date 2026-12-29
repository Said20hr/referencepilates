<x-guest-layout>
    <section class="relative w-full min-h-screen bg-cover bg-center flex items-center justify-center py-24"
             style="background-image: url({{ \App\Models\SiteContent::authBackground() }});">

        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <div class="relative z-10 w-full max-w-5xl mx-auto px-4 py-12">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                {{-- Header --}}
                <div class="px-8 pt-10 pb-6 text-center border-b border-dashed border-gray-200">
                    <p class="rp-label rp-label--center mb-4">Rejoignez-nous</p>
                    <h1 class="rp-heading xl:text-3xl">
                        Créez votre compte<br>
                        <em class="rp-em rp-em--teal">et commencez à pratiquer</em>
                    </h1>
                    <p class="rp-body-text rp-body-text--center mt-3 text-sm">
                        Accédez à l'ensemble de nos cours de Pilates.
                    </p>
                    <x-offer class="mt-4"/>
                </div>

                {{-- Form --}}
                <div class="px-8 py-8 border-b border-dashed border-gray-200" x-data="registerForm()">

                    @if ($errors->any())
                        <p class="rp-form-alert mb-5" role="alert">Votre compte n'a pas encore été créé : vérifiez les champs signalés ci-dessous.</p>
                    @endif

                    <form method="POST" action="{{ route('register') }}" data-rp-form>
                        @csrf

                        {{-- Name Row --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                            <div data-field>
                                <x-label for="firstName"
                                         value="{{ __('Nom') }}"
                                         class="block text-xs font-semibold uppercase tracking-widest text-gray-600 mb-2"/>
                                <input
                                    id="firstName"
                                    class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-[12px] text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400 transition-colors duration-150"
                                    type="text"
                                    name="firstName"
                                    value="{{ old('firstName') }}"
                                    placeholder="Votre nom"
                                    required
                                    autofocus
                                    autocomplete="family-name"/>
                                <x-input-error for="firstName" class="mt-1" role="alert" data-server-error/>
                            </div>
                            <div data-field>
                                <x-label for="lastName"
                                         value="{{ __('Prénom') }}"
                                         class="block text-xs font-semibold uppercase tracking-widest text-gray-600 mb-2"/>
                                <input
                                    id="lastName"
                                    class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-[12px] text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400 transition-colors duration-150"
                                    type="text"
                                    name="lastName"
                                    value="{{ old('lastName') }}"
                                    placeholder="Votre prénom"
                                    required
                                    autocomplete="given-name"/>
                                <x-input-error for="lastName" class="mt-1" role="alert" data-server-error/>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="mb-5" data-field>
                            <x-label for="email"
                                     value="{{ __('Email') }}"
                                     class="block text-xs font-semibold uppercase tracking-widest text-gray-600 mb-2"/>
                            <input
                                id="email"
                                class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-[12px] text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400 transition-colors duration-150"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="votre@email.com"
                                autocomplete="email"
                                required/>
                            <x-input-error for="email" class="mt-1" role="alert" data-server-error/>
                        </div>

                        {{-- Password Row (grid) — plain <input> tags to avoid Blade/Alpine conflict --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">

                            {{-- Password --}}
                            <div data-field>
                                <label for="password"
                                       class="block text-xs font-semibold uppercase tracking-widest text-gray-600 mb-2">
                                    {{ __('Mot de passe') }}
                                </label>
                                <div class="relative">
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        minlength="8"
                                        placeholder="••••••••••"
                                        required
                                        autocomplete="new-password"
                                        x-model="password"
                                        :type="showPassword ? 'text' : 'password'"
                                        @input="checkPassword()"
                                        x-bind:class="password.length === 0
                                            ? 'border-gray-200 focus:ring-teal-400'
                                            : (passwordStrong ? 'border-teal-400 focus:ring-teal-400' : 'border-amber-400 focus:ring-amber-400')"
                                        class="block w-full text-sm py-3 px-4 pr-12 border rounded-[12px] text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 transition-colors duration-150"/>
                                    <button type="button"
                                            @click="showPassword = !showPassword"
                                            aria-label="Afficher le mot de passe"
                                            :aria-label="showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                                            :aria-pressed="showPassword"
                                            class="absolute inset-y-0 right-0 w-11 justify-center flex items-center text-gray-600 hover:text-gray-900 transition-colors duration-150">
                                        <template x-if="!showPassword">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </template>
                                        <template x-if="showPassword">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                            </svg>
                                        </template>
                                    </button>
                                </div>
                                <x-input-error for="password" class="mt-1" role="alert" data-server-error/>

                                {{-- Password rules --}}
                                <div x-show="password.length > 0" class="mt-2 space-y-1">
                                    <p class="text-xs flex items-center gap-1.5"
                                       :class="passwordRules.length ? 'text-teal-600' : 'text-gray-400'">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path x-show="passwordRules.length" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                                            <path x-show="!passwordRules.length" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                                        </svg>
                                        8 caractères minimum
                                    </p>
                                    <p class="text-xs flex items-center gap-1.5"
                                       :class="passwordRules.upper ? 'text-teal-600' : 'text-gray-400'">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path x-show="passwordRules.upper" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                                            <path x-show="!passwordRules.upper" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                                        </svg>
                                        Une majuscule
                                    </p>
                                    <p class="text-xs flex items-center gap-1.5"
                                       :class="passwordRules.number ? 'text-teal-600' : 'text-gray-400'">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path x-show="passwordRules.number" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                                            <path x-show="!passwordRules.number" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                                        </svg>
                                        Un chiffre
                                    </p>
                                </div>
                            </div>

                            {{-- Confirm Password --}}
                            <div data-field>
                                <label for="password_confirmation"
                                       class="block text-xs font-semibold uppercase tracking-widest text-gray-600 mb-2">
                                    {{ __('Confirmer le mot de passe') }}
                                </label>
                                <div class="relative">
                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        data-same="password"
                                        placeholder="••••••••••"
                                        required
                                        autocomplete="new-password"
                                        x-model="passwordConfirm"
                                        :type="showPasswordConfirm ? 'text' : 'password'"
                                        @input="checkConfirm()"
                                        x-bind:class="passwordConfirm.length === 0
                                            ? 'border-gray-200 focus:ring-teal-400'
                                            : (passwordsMatch ? 'border-teal-400 focus:ring-teal-400' : 'border-red-400 focus:ring-red-400')"
                                        class="block w-full text-sm py-3 px-4 pr-12 border rounded-[12px] text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 transition-colors duration-150"/>
                                    <button type="button"
                                            @click="showPasswordConfirm = !showPasswordConfirm"
                                            aria-label="Afficher la confirmation du mot de passe"
                                            :aria-label="showPasswordConfirm ? 'Masquer la confirmation du mot de passe' : 'Afficher la confirmation du mot de passe'"
                                            :aria-pressed="showPasswordConfirm"
                                            class="absolute inset-y-0 right-0 w-11 justify-center flex items-center text-gray-600 hover:text-gray-900 transition-colors duration-150">
                                        <template x-if="!showPasswordConfirm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </template>
                                        <template x-if="showPasswordConfirm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                            </svg>
                                        </template>
                                    </button>
                                </div>
                                <x-input-error for="password_confirmation" class="mt-1" role="alert" data-server-error/>

                                <p x-show="passwordsMatch"
                                   class="mt-1.5 text-xs text-teal-600 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                                    </svg>
                                    Les mots de passe correspondent
                                </p>
                                <p x-show="passwordsMismatch"
                                   class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                    </svg>
                                    Les mots de passe ne correspondent pas
                                </p>
                            </div>

                        </div>

                        {{-- Divider --}}
                        <div class="rp-divider mb-6">Déclarations & conditions</div>

                        {{-- Health Checkbox --}}
                        <div class="mb-4" data-field>
                            <x-label for="health">
                                <div class="flex items-start gap-3">
                                    <x-checkbox name="health" id="health" :checked="(bool) old('health')" class="mt-0.5 accent-teal-600" required/>
                                    <span class="text-xs text-gray-600 leading-5">
                                        {{ __("Je déclare être apte à la pratique du Pilates et n'avoir aucune contre-indication médicale.") }}
                                    </span>
                                </div>
                            </x-label>
                            <x-input-error for="health" class="mt-1" role="alert" data-server-error/>
                        </div>

                        {{-- Terms Checkbox --}}
                        @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                            <div class="mb-6" data-field>
                                <x-label for="terms">
                                    <div class="flex items-start gap-3">
                                        <x-checkbox name="terms" id="terms" :checked="(bool) old('terms')" class="mt-0.5 accent-teal-600" required/>
                                        <span class="text-xs text-gray-600 leading-5">
                                            J'accepte
                                            <a href="{{ route('terms') }}" target="_blank" rel="noopener"
                                               class="font-semibold text-gray-700 hover:text-teal-600 underline underline-offset-2 transition-colors duration-150">
                                                les conditions d'utilisation
                                            </a>
                                            et la
                                            <a href="{{ route('privacy') }}" target="_blank" rel="noopener"
                                               class="font-semibold text-gray-700 hover:text-teal-600 underline underline-offset-2 transition-colors duration-150">
                                                politique de confidentialité
                                            </a>
                                        </span>
                                    </div>
                                </x-label>
                                <x-input-error for="terms" class="mt-1" role="alert" data-server-error/>
                            </div>
                        @endif

                        {{-- Submit --}}
                        <button type="submit" class="rp-btn rp-btn--teal rp-btn--full" data-busy-text="Création du compte…">
                            <span class="rp-btn__main">Créer mon compte</span>
                            <span class="rp-btn__sub">{{ \App\Models\Plan::TRIAL_DAYS }} jours gratuits · Sans engagement</span>
                        </button>

                    </form>
                </div>

                {{-- Social Login --}}
                <div class="px-8 py-6 border-b border-dashed border-gray-200">
                    <div class="flex items-center justify-center mb-5">
                        <hr class="w-full border-gray-200">
                        <span class="mx-4 text-xs font-semibold uppercase tracking-widest text-gray-600 whitespace-nowrap">Ou</span>
                        <hr class="w-full border-gray-200">
                    </div>
                    <a href="{{ route('social.redirect', 'google') }}"
                       class="rp-btn rp-btn--outline gap-2 w-full text-center">
                        <img alt="Google" class="w-5 h-5" src="{{ asset('guest/img/google.svg') }}"/>
                        <span>Créer un compte avec Google</span>
                    </a>
                </div>

                {{-- Login Link --}}
                <div class="px-8 py-5 text-center bg-gray-50">
                    <p class="rp-body-text rp-body-text--sm">
                        {{ __("Vous avez déjà un compte ?") }}
                        <a href="{{ route('login') }}"
                           class="font-semibold text-teal-600 hover:text-teal-800 transition-colors duration-150 ml-1">
                            {{ __("Se connecter") }}
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </section>

    <script>
        function registerForm() {
            return {
                password: '',
                passwordConfirm: '',
                showPassword: false,
                showPasswordConfirm: false,
                passwordRules: { length: false, upper: false, number: false },
                passwordStrong: false,
                passwordsMatch: false,
                passwordsMismatch: false,

                checkPassword() {
                    this.passwordRules = {
                        length: this.password.length >= 8,
                        upper:  /[A-Z]/.test(this.password),
                        number: /[0-9]/.test(this.password),
                    };
                    this.passwordStrong = this.passwordRules.length
                        && this.passwordRules.upper
                        && this.passwordRules.number;
                    this.checkConfirm();
                },
                checkConfirm() {
                    this.passwordsMatch    = this.passwordConfirm.length > 0 && this.password === this.passwordConfirm;
                    this.passwordsMismatch = this.passwordConfirm.length > 0 && this.password !== this.passwordConfirm;
                },
            };
        }
    </script>

</x-guest-layout>
