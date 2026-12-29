<x-guest-layout>
    <section class="relative w-full min-h-screen bg-cover bg-center flex items-center justify-center py-24"
             style="background-image: url({{ \App\Models\SiteContent::authBackground() }});">

        <div class="absolute inset-0 bg-black bg-opacity-60"></div>

        <div class="relative z-10 w-full max-w-4xl mx-auto px-4 py-12">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                {{-- ── Header ── --}}
                <div class="px-8 pt-10 pb-6 text-center border-b border-dashed border-gray-200">
                    <p class="rp-label rp-label--center mb-4">Référence Pilates</p>
                    <h1 class="rp-heading rp-heading--sm">
                        Bienvenue dans<br>
                        <em class="rp-em rp-em--teal">votre nouvelle pratique</em>
                    </h1>
                    <p class="rp-body-text rp-body-text--center mt-3 text-sm">
                        Votre abonnement est activé. Tout est prêt pour commencer.
                    </p>
                </div>

                {{-- ── Success badge ── --}}
                <div class="flex justify-center pt-8 pb-2">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-2xl bg-teal-500 flex items-center justify-center shadow-lg shadow-teal-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-teal-400 rounded-full
                                     animate-ping opacity-75"></span>
                    </div>
                </div>

                {{-- ── Body ── --}}
                <div class="px-8 pt-6 pb-8 border-b border-dashed border-gray-200">

                    {{-- Welcome message --}}
                    <div class="text-center mb-8">
                        <h2 class="text-xl font-black text-gray-900 mb-2">
                            Abonnement activé avec succès !
                        </h2>
                        <p class="text-sm text-gray-500 leading-relaxed max-w-lg mx-auto">
                            @if($hasTrial)
                                Vous bénéficiez de <strong class="text-gray-700">{{ \App\Models\Plan::TRIAL_DAYS }} jours d'essai gratuit</strong>.
                                Aucun montant ne sera prélevé avant la fin de cette période.
                            @else
                                Votre paiement est confirmé et votre accès est ouvert.
                            @endif
                            Vous pouvez annuler à tout moment depuis votre espace membre.
                        </p>
                    </div>

                    {{-- What's included --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-8">
                        @foreach([
                            ['icon' => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664zM21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                             'title' => 'Accès illimité aux vidéos',
                             'text'  => 'Toute la bibliothèque Pilates disponible 24h/24'],
                            ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                             'title' => 'Tous niveaux',
                             'text'  => 'Débutant, intermédiaire, avancé'],
                            ['icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                             'title' => 'Nouvelles vidéos chaque mois',
                             'text'  => 'Programme enrichi régulièrement'],
                            ['icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z',
                             'title' => 'Support inclus',
                             'text'  => 'Une question ? Nous sommes là pour vous'],
                        ] as $item)
                            <div class="flex items-start gap-3 p-4 rounded-xl bg-gray-50 border border-gray-100">
                                <span class="shrink-0 w-9 h-9 rounded-xl bg-teal-50 border border-teal-100
                                             flex items-center justify-center mt-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">{{ $item['title'] }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $item['text'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Trial reminder --}}
                    <div class="flex items-start gap-3 px-4 py-3.5 rounded-xl bg-amber-50 border border-amber-100 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-xs text-amber-700 font-semibold leading-relaxed">
                            {{ $hasTrial ? 'Votre essai gratuit de '.\App\Models\Plan::TRIAL_DAYS.' jours commence aujourd\'hui.' : 'Votre abonnement se renouvelle automatiquement chaque mois.' }}
                            Vous pouvez annuler à tout moment depuis
                            <strong>Mon abonnement</strong> dans votre espace membre — aucune question posée.
                        </p>
                    </div>

                    {{-- CTA --}}
                    <a href="{{ route('dashboard.courses.index') }}"
                       class="rp-btn rp-btn--teal rp-btn--full w-full">
                        <span class="rp-btn__main">Commencer à pratiquer maintenant</span>
                        <span class="rp-btn__sub">Accédez à toute la bibliothèque de cours</span>
                    </a>
                </div>

                {{-- ── Footer links ── --}}
                <div class="px-8 py-5 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <a href="{{ route('dashboard.billing.index') }}"
                       class="flex items-center gap-1.5 text-xs font-semibold text-gray-500
                              hover:text-teal-600 transition-colors duration-150">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        Gérer mon abonnement
                    </a>
                    <a href="{{ route('dashboard.calendar') }}"
                       class="flex items-center gap-1.5 text-xs font-semibold text-gray-500
                              hover:text-teal-600 transition-colors duration-150">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Voir le calendrier des cours
                    </a>
                </div>

            </div>
        </div>
    </section>
</x-guest-layout>
