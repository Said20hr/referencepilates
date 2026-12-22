<x-guest-layout>
    <section class="relative w-full min-h-screen bg-cover bg-center flex items-center justify-center py-24"
             style="background-image: url({{ \App\Models\SiteContent::authBackground() }});">

        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <div class="relative z-10 w-full max-w-md mx-auto px-4 py-12">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden" x-data="{ recovery: false }">

                {{-- Header --}}
                <div class="px-8 pt-10 pb-6 text-center border-b border-dashed border-gray-200">
                    <p class="rp-label rp-label--center mb-4">Espace membre</p>
                    <h1 class="rp-heading rp-heading--sm">
                        Vérification en<br>
                        <em class="rp-em rp-em--teal">deux étapes</em>
                    </h1>
                    <p class="rp-body-text rp-body-text--center mt-3 text-sm" x-show="! recovery">
                        Saisissez le code généré par votre application d'authentification.
                    </p>
                    <p class="rp-body-text rp-body-text--center mt-3 text-sm" x-show="recovery" style="display:none;">
                        Saisissez l'un de vos codes de récupération.
                    </p>
                </div>

                {{-- Form --}}
                <div class="px-8 py-8">
                    <x-validation-errors class="mb-5"/>

                    <form method="POST" action="{{ route('two-factor.login') }}">
                        @csrf

                        {{-- OTP code --}}
                        <div class="mb-5" x-show="! recovery">
                            <label for="code"
                                   class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-2">
                                Code d'authentification
                            </label>
                            <input id="code"
                                   type="text"
                                   inputmode="numeric"
                                   name="code"
                                   autofocus
                                   x-ref="code"
                                   autocomplete="one-time-code"
                                   placeholder="000 000"
                                   class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-lg text-gray-700
                                          placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400
                                          transition-colors duration-150 font-mono tracking-widest text-center"/>
                        </div>

                        {{-- Recovery code --}}
                        <div class="mb-5" x-show="recovery" style="display:none;">
                            <label for="recovery_code"
                                   class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-2">
                                Code de récupération
                            </label>
                            <input id="recovery_code"
                                   type="text"
                                   name="recovery_code"
                                   x-ref="recovery_code"
                                   autocomplete="one-time-code"
                                   placeholder="xxxxx-xxxxx"
                                   class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-lg text-gray-700
                                          placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400
                                          transition-colors duration-150 font-mono tracking-widest text-center"/>
                        </div>

                        {{-- Toggle link --}}
                        <div class="mb-7 text-right">
                            <button type="button"
                                    x-show="! recovery"
                                    x-on:click="recovery = true; $nextTick(() => { $refs.recovery_code.focus() })"
                                    class="text-xs font-semibold text-gray-400 hover:text-gray-700 transition-colors duration-150 uppercase tracking-wider">
                                Utiliser un code de récupération
                            </button>
                            <button type="button"
                                    x-show="recovery" style="display:none;"
                                    x-on:click="recovery = false; $nextTick(() => { $refs.code.focus() })"
                                    class="text-xs font-semibold text-gray-400 hover:text-gray-700 transition-colors duration-150 uppercase tracking-wider">
                                Utiliser un code d'authentification
                            </button>
                        </div>

                        <a href="#" onclick="this.closest('form').submit(); return false;"
                           class="rp-btn rp-btn--teal rp-btn--full cursor-pointer">
                            <span class="rp-btn__main">Se connecter</span>
                            <span class="rp-btn__sub">Validez votre identité pour continuer</span>
                        </a>
                        <button type="submit" class="sr-only">Submit</button>
                    </form>
                </div>

            </div>
        </div>
    </section>
</x-guest-layout>
