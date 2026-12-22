<x-guest-layout>
    <section class="relative w-full min-h-screen bg-cover bg-center flex items-center justify-center py-24"
             style="background-image: url({{ \App\Models\SiteContent::authBackground() }});">

        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <div class="relative z-10 w-full max-w-4xl  mx-auto px-4 py-12">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                {{-- Header --}}
                <div class="px-8 pt-10 pb-6 text-center border-b border-dashed border-gray-200">
                    <p class="rp-label rp-label--center mb-4">Espace membre</p>
                    <h1 class="rp-heading rp-heading--sm">
                        Heureux de vous<br>
                        <em class="rp-em rp-em--teal">revoir</em>
                    </h1>
                    <p class="rp-body-text rp-body-text--center mt-3 text-sm">
                        Connectez-vous et reprenez votre pratique là où vous l'avez laissée.
                    </p>
                </div>

                {{-- Form --}}
                <div class="px-8 py-8 border-b border-dashed border-gray-200">
                    @if (session('status'))
                        <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800" role="status">
                            {{ session('status') }}
                        </div>
                    @endif
                    <x-validation-errors class="mb-5"/>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-5">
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
                                required/>
                            <x-input-error for="email" class="mt-1"/>
                        </div>

                        <div class="mb-3">
                            <x-label for="password"
                                     value="{{ __('Mot de passe') }}"
                                     class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-2"/>
                            <x-input
                                id="password"
                                class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-lg text-gray-700
                                       placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400
                                       transition-colors duration-150"
                                type="password"
                                name="password"
                                placeholder="••••••••••"
                                required
                                autocomplete="current-password"/>
                            <x-input-error for="password" class="mt-1"/>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="mb-7 text-right">
                                <a href="{{ route('password.request') }}"
                                   class="text-xs font-semibold text-gray-400 hover:text-gray-700 transition-colors duration-150 uppercase tracking-wider">
                                    {{ __('Mot de passe oublié ?') }}
                                </a>
                            </div>
                        @endif

                        <a href="#" onclick="this.closest('form').submit(); return false;"
                           class="rp-btn rp-btn--teal rp-btn--full cursor-pointer">
                            <span class="rp-btn__main">Se connecter</span>
                            <span class="rp-btn__sub">Accédez à tous vos cours</span>
                        </a>
                        {{-- Hidden submit to keep form working --}}
                        <button type="submit" class="sr-only">Submit</button>
                    </form>
                </div>

                {{-- Social Login --}}
                <div class="px-8 py-6 border-b border-dashed border-gray-200">
                    <div class="flex items-center justify-center mb-5">
                        <hr class="w-full border-gray-200">
                        <span class="mx-4 text-xs font-semibold uppercase tracking-widest text-gray-400 whitespace-nowrap">Ou</span>
                        <hr class="w-full border-gray-200">
                    </div>

                    <a href="{{ route('social.redirect', 'google') }}"
                       class="rp-btn rp-btn--outline flex items-center justify-center gap-3 w-full">
                        <img alt="Google" class="w-5 h-5" src="{{ asset('guest/img/google.svg') }}"/>
                        <span>Se connecter avec Google</span>
                    </a>
                </div>

                {{-- Register Link --}}
                @if (Route::has('register'))
                    <div class="px-8 py-5 text-center bg-gray-50">
                        <p class="rp-body-text rp-body-text--sm">
                            {{ __("Pas encore membre ?") }}
                            <a href="{{ route('register') }}"
                               class="font-semibold text-teal-600 hover:text-teal-800 transition-colors duration-150 ml-1">
                                {{ __("Créer un compte") }}
                            </a>
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </section>
</x-guest-layout>
