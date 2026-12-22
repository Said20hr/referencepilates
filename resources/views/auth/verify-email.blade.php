<x-guest-layout>
    <section class="relative w-full min-h-screen bg-cover bg-center flex items-center justify-center py-24"
             style="background-image: url({{ \App\Models\SiteContent::authBackground() }});">

        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <div class="relative z-10 w-full max-w-4xl mx-auto px-4 py-12">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                {{-- ── Header ── --}}
                <div class="px-8 pt-10 pb-6 text-center border-b border-dashed border-gray-200">
                    <p class="rp-label rp-label--center mb-4">Vérification requise</p>
                    <h1 class="rp-heading rp-heading--sm">
                        Confirmez votre<br>
                        <em class="rp-em rp-em--teal">adresse email</em>
                    </h1>
                    <p class="rp-body-text rp-body-text--center mt-3 text-sm">
                        Accédez à tous vos cours dès la confirmation de votre adresse.
                    </p>
                </div>

                {{-- ── Body ── --}}
                <div class="px-8 py-8 border-b border-dashed border-gray-200">

                    {{-- Illustration --}}
                    <div class="flex justify-center mb-6">
                        <div class="w-16 h-16 rounded-2xl bg-teal-50 border border-teal-100
                                    flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-teal-500"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7
                                         a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Description --}}
                    <p class="text-sm text-gray-600 leading-relaxed text-center mb-6">
                        Un email de vérification vous a été envoyé à
                        <strong class="text-gray-900">{{ auth()->user()->email }}</strong>.
                        Cliquez sur le lien contenu dans cet email pour activer votre compte.
                    </p>

                    {{-- Success flash --}}
                    @if(session('status') === 'verification-link-sent')
                        <div class="flex items-center gap-3 px-4 py-3 mb-5 rounded-xl
                                    bg-teal-50 border border-teal-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600 shrink-0"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            <p class="text-sm font-semibold text-teal-700">
                                Un nouvel email de vérification vient d'être envoyé.
                            </p>
                        </div>
                    @endif

                    {{-- Info box --}}
                    <div class="flex items-start gap-3 px-4 py-3 rounded-xl bg-amber-50 border border-amber-100 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-xs text-amber-700 font-semibold leading-relaxed">
                            Vous ne trouvez pas l'email ? Vérifiez votre dossier spam ou courrier indésirable.
                        </p>
                    </div>

                    {{-- Resend button --}}
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="rp-btn rp-btn--teal rp-btn--full w-full">
                            <span class="rp-btn__main">Renvoyer l'email de vérification</span>
                            <span class="rp-btn__sub">Vérifiez vos spams si vous ne le recevez pas</span>
                        </button>
                    </form>
                </div>

                {{-- ── Footer ── --}}
                <div class="px-8 py-5 bg-gray-50 flex items-center justify-between">
                    <p class="text-xs text-gray-400 font-semibold">
                        Ce n'est pas votre compte ?
                    </p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex items-center gap-1.5 text-xs font-bold text-red-500
                                       hover:text-red-700 transition-colors duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6
                                         a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Se déconnecter
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>
</x-guest-layout>
