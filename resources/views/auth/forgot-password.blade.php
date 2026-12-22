<x-guest-layout>
    <section class="relative w-full min-h-screen bg-cover bg-center flex items-center justify-center py-24"
             style="background-image: url({{ \App\Models\SiteContent::authBackground() }});">

        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <div class="relative z-10 w-full max-w-xl mx-auto px-4 py-12">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                {{-- Header --}}
                <div class="px-8 pt-10 pb-6 text-center border-b border-dashed border-gray-200">
                    <p class="rp-label rp-label--center mb-4">Sécurité du compte</p>
                    <h1 class="rp-heading rp-heading--sm">
                        Mot de passe<br>
                        <em class="rp-em rp-em--teal">oublié ?</em>
                    </h1>
                    <p class="rp-body-text rp-body-text--center mt-3 text-sm">
                        Renseignez votre adresse email et nous vous enverrons un lien pour choisir un nouveau mot de passe.
                    </p>
                </div>

                {{-- Form --}}
                <div class="px-8 py-8 border-b border-dashed border-gray-200">

                    @if (session('status'))
                        <div class="mb-6 flex items-center gap-2 px-4 py-3 rounded-lg bg-teal-50 border border-teal-200 text-teal-700 text-sm font-medium">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ session('status') }}
                        </div>
                    @endif

                    <x-validation-errors class="mb-5"/>

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-7">
                            <x-label for="email"
                                     value="{{ __('Email') }}"
                                     class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-2"/>
                            <x-input
                                id="email"
                                class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-lg text-gray-700
                                       placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400
                                       transition-colors duration-150"
                                type="email"
                                name="email"
                                :value="old('email')"
                                placeholder="votre@email.com"
                                required
                                autofocus/>
                            <x-input-error for="email" class="mt-1"/>
                        </div>

                        <a href="#" onclick="this.closest('form').submit(); return false;"
                           class="rp-btn rp-btn--teal rp-btn--full cursor-pointer">
                            <span class="rp-btn__main">Envoyer le lien de réinitialisation</span>
                            <span class="rp-btn__sub">Vérifiez votre boîte mail</span>
                        </a>
                        <button type="submit" class="sr-only">Submit</button>

                    </form>
                </div>

                {{-- Back to login --}}
                <div class="px-8 py-5 text-center bg-gray-50">
                    <p class="rp-body-text rp-body-text--sm">
                        {{ __("Vous vous souvenez de votre mot de passe ?") }}
                        <a href="{{ route('login') }}"
                           class="font-semibold text-teal-600 hover:text-teal-800 transition-colors duration-150 ml-1">
                            {{ __("Se connecter") }}
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </section>
</x-guest-layout>
