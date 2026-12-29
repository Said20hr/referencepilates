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
            0%   { box-shadow: 0 0 0 0 rgba(220,38,38,.4); }
            70%  { box-shadow: 0 0 0 18px rgba(220,38,38,0); }
            100% { box-shadow: 0 0 0 0 rgba(220,38,38,0); }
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
        @keyframes flicker {
            0%,19%,21%,23%,25%,54%,56%,100% { opacity: 1; }
            20%,24%,55% { opacity: .3; }
        }

        .fade-up    { opacity: 0; animation: fadeUp .55s ease forwards; }
        .delay-1    { animation-delay: .10s; }
        .delay-2    { animation-delay: .20s; }
        .delay-3    { animation-delay: .30s; }
        .delay-4    { animation-delay: .42s; }

        .float      { animation: floatY 4s ease-in-out infinite; }
        .pulse-icon { animation: pulse-ring 2.5s cubic-bezier(.4,0,.6,1) infinite; }
        .spin-slow  { animation: spin-slow 18s linear infinite; }
        .flicker    { animation: flicker 4s infinite; }

        .glitch-overlay {
            position: absolute; inset: 0;
            color: #f87171;
            animation: glitch 3.5s infinite;
            pointer-events: none;
            user-select: none;
        }
    </style>

    <div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gray-950">

        {{-- Background image --}}
        <img class="absolute inset-0 w-full h-full object-cover opacity-20 blur-sm scale-105"
             src="{{ asset('guest/img/web/mouvement-1600.webp') }}" alt="">

        {{-- Decorative spinning rings — red tint for 500 --}}
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <div class="w-[520px] h-[520px] rounded-full border border-red-700/20 spin-slow"></div>
            <div class="absolute w-[380px] h-[380px] rounded-full border border-red-600/15 spin-slow"
                 style="animation-direction:reverse;animation-duration:12s"></div>
        </div>

        {{-- Dark gradient vignette --}}
        <div class="absolute inset-0 bg-gradient-to-b from-gray-950/80 via-gray-950/50 to-gray-950/90"></div>

        {{-- Content --}}
        <div class="relative z-10 w-full max-w-lg mx-auto px-6 py-16 text-center">

            {{-- 500 number with red glitch --}}
            <div class="fade-up delay-1 relative inline-block mb-2 select-none">
            <span class="block text-[7rem] leading-none font-extrabold tracking-tighter text-white/90 flicker">
                500
            </span>
                <span class="glitch-overlay block text-[7rem] leading-none font-extrabold tracking-tighter"
                      aria-hidden="true">500</span>
            </div>

            {{-- Divider pill — red for server error --}}
            <div class="fade-up delay-1 flex items-center justify-center gap-3 mb-6">
                <div class="h-px w-16 bg-gradient-to-r from-transparent to-red-500"></div>
                <span class="text-xs font-extrabold uppercase tracking-widest text-red-400 px-3 py-1
                         bg-red-900/40 border border-red-700/50 rounded-full">
                Erreur serveur
            </span>
                <div class="h-px w-16 bg-gradient-to-l from-transparent to-red-500"></div>
            </div>

            {{-- Headline --}}
            <h1 class="fade-up delay-2 text-2xl sm:text-3xl font-extrabold text-white mb-4 leading-snug">
                Quelque chose s'est mal passé.
            </h1>

            {{-- Description --}}
            <p class="fade-up delay-2 text-base text-gray-400 leading-relaxed mb-10 max-w-sm mx-auto">
                Une erreur inattendue s'est produite sur nos serveurs. Notre équipe technique a été notifiée et travaille à résoudre le problème. Veuillez réessayer dans quelques instants.
            </p>

            {{-- Info card --}}
            <div class="fade-up delay-3 bg-white/5 border border-white/10 backdrop-blur-sm
                    rounded-2xl px-6 py-5 mb-8 text-left space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-800/60 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-300 font-semibold">Que pouvez-vous faire ?</p>
                </div>
                <ul class="space-y-2 pl-11">
                    <li class="flex items-center gap-2 text-sm text-gray-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>
                        Attendez quelques secondes et rechargez la page
                    </li>
                    <li class="flex items-center gap-2 text-sm text-gray-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>
                        Videz le cache de votre navigateur
                    </li>
                    <li class="flex items-center gap-2 text-sm text-gray-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>
                        Contactez le support si le problème persiste
                    </li>
                </ul>
            </div>

            {{-- Actions --}}
            <div class="fade-up delay-4 flex flex-col sm:flex-row items-center justify-center gap-3">

                {{-- Reload --}}
                <button onclick="window.location.reload()"
                        class="w-full sm:w-auto flex items-center justify-center gap-2.5
                           px-7 py-4 bg-red-700 hover:bg-red-600
                           text-white text-base font-extrabold rounded-2xl
                           transition-all duration-200 shadow-lg shadow-red-900/40
                           hover:shadow-red-700/50 hover:-translate-y-0.5 active:translate-y-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Recharger la page
                </button>

                {{-- Home --}}
                <a href="{{ url('/') }}"
                   class="w-full sm:w-auto flex items-center justify-center gap-2.5
                      px-7 py-4 bg-white/5 hover:bg-white/10
                      text-gray-300 hover:text-white text-base font-bold rounded-2xl
                      border-2 border-white/10 hover:border-white/20
                      transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Retour à l'accueil
                </a>
            </div>

            {{-- Auto-retry countdown --}}
            <div class="fade-up delay-4 mt-8">
                <p class="text-sm text-gray-600 font-semibold">
                    Rechargement automatique dans
                    <span id="countdown" class="text-red-400 font-extrabold">30</span>s
                </p>
                <div class="mt-2 h-1 bg-white/10 rounded-full overflow-hidden max-w-xs mx-auto">
                    <div id="countdown-bar"
                         class="h-full bg-red-600/60 rounded-full"
                         style="width:100%; transition: width 1s linear"></div>
                </div>
            </div>

            {{-- Footer signature --}}
            <p class="fade-up delay-4 text-xs text-gray-600 mt-8 font-semibold tracking-widest uppercase">
                Référence Pilates — Erreur 500
            </p>

        </div>
    </div>

    <script>
        (() => {
            const total   = 30;
            let remaining = total;

            const countEl = document.getElementById('countdown');
            const barEl   = document.getElementById('countdown-bar');

            const tick = () => {
                remaining--;
                if (countEl) countEl.textContent = remaining;
                if (barEl)   barEl.style.width   = ((remaining / total) * 100) + '%';
                if (remaining <= 0) { window.location.reload(); return; }
                setTimeout(tick, 1000);
            };

            setTimeout(tick, 1000);
        })();
    </script>
</x-layouts.errors>
