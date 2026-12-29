<x-layouts.errors>
    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes floatY {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-12px); }
        }
        @keyframes pulse-ring {
            0%   { box-shadow: 0 0 0 0 rgba(13,148,136,.4); }
            70%  { box-shadow: 0 0 0 18px rgba(13,148,136,0); }
            100% { box-shadow: 0 0 0 0 rgba(13,148,136,0); }
        }
        @keyframes spin-slow {
            to { transform: rotate(360deg); }
        }
        @keyframes glitch {
            0%,100% { clip-path: inset(0 0 98% 0); transform: translate(-4px, 0); }
            20%     { clip-path: inset(30% 0 50% 0); transform: translate(4px, 0); }
            40%     { clip-path: inset(60% 0 20% 0); transform: translate(-2px, 0); }
            60%     { clip-path: inset(10% 0 80% 0); transform: translate(3px, 0); }
            80%     { clip-path: inset(80% 0 5% 0);  transform: translate(-3px, 0); }
        }

        .fade-up        { opacity: 0; animation: fadeUp .55s ease forwards; }
        .delay-1        { animation-delay: .10s; }
        .delay-2        { animation-delay: .20s; }
        .delay-3        { animation-delay: .30s; }
        .delay-4        { animation-delay: .42s; }

        .float          { animation: floatY 4s ease-in-out infinite; }
        .pulse-icon     { animation: pulse-ring 2.5s cubic-bezier(.4,0,.6,1) infinite; }
        .spin-slow      { animation: spin-slow 18s linear infinite; }

        .glitch-overlay {
            position: absolute; inset: 0;
            color: #90cdc5;
            animation: glitch 3.5s infinite;
            pointer-events: none;
            user-select: none;
        }
    </style>

    <div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gray-450">

        {{-- Background image with overlay --}}
        <img class="absolute inset-0 w-full h-full object-cover opacity-20 blur-sm scale-105"
             src="{{ asset('guest/img/web/mouvement-1600.webp') }}" alt="">

        {{-- Decorative spinning ring --}}
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <div class="w-[520px] h-[520px] rounded-full border border-teal-700/20 spin-slow"></div>
            <div class="absolute w-[380px] h-[380px] rounded-full border border-teal-600/15 spin-slow" style="animation-direction:reverse;animation-duration:12s"></div>
        </div>

        {{-- Dark gradient vignette --}}
        <div class="absolute inset-0 bg-gradient-to-b from-gray-950/80 via-gray-950/50 to-gray-950/90"></div>

        {{-- Content --}}
        <div class="relative z-10 w-full max-w-lg mx-auto px-6 py-16 text-center">


            {{-- 404 number with glitch effect --}}
            <div class="fade-up delay-1 relative inline-block mb-2 select-none">
            <span class="block text-[7rem] leading-none font-extrabold tracking-tighter text-white/90">
                403
            </span>
                {{-- Glitch layer --}}
                <span class="glitch-overlay block text-[7rem] leading-none font-extrabold tracking-tighter"
                      aria-hidden="true">403</span>
            </div>

            {{-- Divider pill --}}
            <div class="fade-up delay-1 flex items-center justify-center gap-3 mb-6">
                <div class="h-px w-16 bg-gradient-to-r from-transparent to-teal-500"></div>
                <span class="text-xs font-extrabold uppercase tracking-widest text-teal-400 px-3 py-1
                         bg-teal-900/40 border border-teal-700/50 rounded-full">
                Accès refusé
            </span>
                <div class="h-px w-16 bg-gradient-to-l from-transparent to-teal-500"></div>
            </div>

            {{-- Headline --}}
            <h1 class="fade-up delay-2 text-2xl sm:text-3xl font-extrabold text-white mb-4 leading-snug">
                Cette page est réservée.
            </h1>

            {{-- Description --}}
            <p class="fade-up delay-2 text-base text-gray-400 leading-relaxed mb-10 max-w-sm mx-auto">
                @auth
                    Votre compte n'a pas accès à cette page. Elle est réservée à l'équipe de Référence Pilates.
                @else
                    Connectez-vous avec le bon compte pour accéder à cette page.
                @endauth
            </p>

            {{-- Info card --}}
            <div class="fade-up delay-3 bg-white/5 border border-white/10 backdrop-blur-sm
                    rounded-2xl px-6 py-5 mb-8 text-left space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-teal-800/60 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-teal-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-300 font-semibold">Que pouvez-vous faire ?</p>
                </div>
                <ul class="space-y-2 pl-11">
                    <li class="flex items-center gap-2 text-sm text-gray-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500 shrink-0"></span>
                        Vérifiez que vous êtes connecté avec le bon compte
                    </li>
                    <li class="flex items-center gap-2 text-sm text-gray-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500 shrink-0"></span>
                        Retrouvez vos vidéos dans votre espace membre
                    </li>
                    <li class="flex items-center gap-2 text-sm text-gray-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500 shrink-0"></span>
                        Une question ? Écrivez-nous depuis la page Contact
                    </li>
                </ul>
            </div>

            {{-- Actions --}}
            <div class="fade-up delay-4 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ auth()->check() ? route('dashboard.courses.index') : route('login') }}"
                   class="w-full sm:w-auto flex items-center justify-center gap-2.5
                      px-7 py-4 bg-teal-600 hover:bg-teal-500
                      text-white text-base font-extrabold rounded-2xl
                      transition-all duration-200 shadow-lg shadow-teal-900/40
                      hover:shadow-teal-700/50 hover:-translate-y-0.5 active:translate-y-0" style="white-space:nowrap;">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    {{ auth()->check() ? 'Aller à mon espace' : 'Se connecter' }}
                </a>
                <button onclick="history.back()"
                        class="w-full sm:w-auto flex items-center justify-center gap-2.5
                           px-7 py-4 bg-white/5 hover:bg-white/10
                           text-gray-300 hover:text-white text-base font-bold rounded-2xl
                           border-2 border-white/10 hover:border-white/20
                           transition-all duration-200" style="white-space:nowrap;">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Page précédente
                </button>
            </div>

            {{-- Footer signature --}}
            <p class="fade-up delay-4 text-xs text-gray-600 mt-10 font-semibold tracking-widest uppercase">
                Référence Pilates — Erreur 403
            </p>

        </div>
    </div>
</x-layouts.errors>
