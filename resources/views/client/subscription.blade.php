<x-layouts.client>
    <style>
        /* ── Loading spinner ── */
        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner {
            display: inline-block;
            width: 18px; height: 18px;
            border: 3px solid rgba(255,255,255,0.35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            flex-shrink: 0;
        }
        .spinner-dark {
            border-color: rgba(17,24,39,0.15);
            border-top-color: #111827;
        }
        .spinner-teal {
            border-color: rgba(13,148,136,0.2);
            border-top-color: #0d9488;
        }
        .spinner-red {
            border-color: rgba(220,38,38,0.2);
            border-top-color: #dc2626;
        }

        /* ── Pulse badge (active) ── */
        @keyframes pulse-ring {
            0%   { box-shadow: 0 0 0 0 rgba(13,148,136,.5); }
            70%  { box-shadow: 0 0 0 8px rgba(13,148,136,0); }
            100% { box-shadow: 0 0 0 0 rgba(13,148,136,0); }
        }
        .pulse-active { animation: pulse-ring 2.4s cubic-bezier(.4,0,.6,1) infinite; }

        /* ── Fade-in stagger ── */
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(14px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .fade-up { opacity:0; animation: fadeUp .5s ease forwards; }
        .delay-1 { animation-delay:.09s; }
        .delay-2 { animation-delay:.18s; }
        .delay-3 { animation-delay:.27s; }
        .delay-4 { animation-delay:.36s; }
        .delay-5 { animation-delay:.45s; }

        /* ── Locked buttons ── */
        button[disabled], button.loading {
            cursor: not-allowed !important;
            opacity: .7;
            pointer-events: none;
        }

        /* ── Modal entrance ── */
        .modal-panel { animation: modalIn .25s ease; }
        @keyframes modalIn {
            from { opacity:0; transform:scale(.95) translateY(8px); }
            to   { opacity:1; transform:scale(1) translateY(0); }
        }

        /* ── Trial dot blink ── */
        @keyframes dotBlink {
            0%,100% { opacity:1; } 50% { opacity:.3; }
        }
        .dot-blink { animation: dotBlink 2s ease-in-out infinite; }

        /* ── Accessible base classes ── */
        .a11y-label {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #374151;
        }
        .a11y-value {
            font-size: 1rem;
            font-weight: 700;
            color: #111827;
        }
    </style>

    <div class="min-h-screen pb-40">
        <div class="mx-auto px-5 xl:px-12 pt-12 pb-24">

            {{-- PAGE HEADER --}}
            <div class="mb-8 fade-up">
                <p class="rp-label mb-2">Mon espace</p>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Mon abonnement</h1>
                <p class="text-base text-gray-600 mt-1.5">Gérez votre abonnement et vos informations de facturation.</p>
            </div>

            {{-- Flash success --}}
            @if(session('success'))
                <div class="flex items-center gap-4 px-5 py-4 mb-6 bg-teal-50 border-2 border-teal-300 rounded-2xl fade-up">
                    <div class="shrink-0 w-10 h-10 rounded-full bg-teal-200 flex items-center justify-center">
                        <svg class="w-5 h-5 text-teal-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <p class="text-base font-bold text-teal-900">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Flash error --}}
            @if($errors->any())
                <div class="flex items-center gap-4 px-5 py-4 mb-6 bg-red-50 border-2 border-red-300 rounded-2xl fade-up">
                    <div class="shrink-0 w-10 h-10 rounded-full bg-red-200 flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-base font-bold text-red-900">{{ $errors->first() }}</p>
                </div>
            @endif

            {{-- VIP banner --}}
            @if(auth()->user()->vip > (\Carbon\Carbon::parse(auth()->user()->created_at)->diffInDays(\Carbon\Carbon::now())))
                @php
                    $vipDaysLeft  = auth()->user()->vip - \Carbon\Carbon::parse(auth()->user()->created_at)->diffInDays(\Carbon\Carbon::now());
                    $vipExpiresAt = now()->addDays($vipDaysLeft)->format('d/m/Y');
                @endphp
                <div class="flex items-center gap-4 p-5 mb-6 bg-gradient-to-r from-teal-50 to-emerald-50 border-2 border-teal-300 rounded-2xl fade-up delay-1">
                    <div class="shrink-0 w-12 h-12 rounded-xl bg-teal-600 flex items-center justify-center shadow-sm">
                        <ion-icon name="gift-outline" class="text-white text-2xl"></ion-icon>
                    </div>
                    <div class="flex-1">
                        <p class="text-base font-extrabold text-teal-900">Accès offert actif</p>
                        <p class="text-sm text-teal-800 mt-0.5 font-medium">
                            Expire le <strong>{{ $vipExpiresAt }}</strong> — encore <strong>{{ $vipDaysLeft }} jour(s)</strong>.
                        </p>
                    </div>
                    <span class="shrink-0 text-sm font-extrabold text-teal-900 bg-teal-200 px-4 py-2 rounded-full border-2 border-teal-400">
                    {{ $vipDaysLeft }}j restants
                </span>
                </div>
            @endif

            {{-- SUBSCRIPTION BLOCK --}}
            @if(!$subscriptions->isEmpty())
                @php
                    $subscription = $subscriptions->first();

                    $isPastDue = $subscription->stripe_status === 'past_due';
                    $isGrace   = $subscription->onGracePeriod();
                    $isTrial   = !$isGrace && $subscription->onTrial();
                    $isEnded   = $subscription->ended();
                    $isActive  = !$isPastDue && !$isGrace && !$isTrial && !$isEnded
                                 && auth()->user()->subscribed($plan->stripe_name ?? '');

                    $statusLabel = match(true) {
                        $isPastDue => 'Paiement en échec',
                        $isGrace   => 'Résiliée – Période de grâce',
                        $isTrial   => 'Essai gratuit en cours',
                        $isActive  => 'Actif',
                        $isEnded   => 'Expiré',
                        default    => ucfirst($subscription->stripe_status ?? '—'),
                    };

                    $statusColor = match(true) {
                        $isPastDue => 'bg-red-100 text-red-900 border-red-400',
                        $isGrace   => 'bg-amber-100 text-amber-900 border-amber-400',
                        $isTrial   => 'bg-blue-100 text-blue-900 border-blue-400',
                        $isActive  => 'bg-teal-100 text-teal-900 border-teal-400',
                        $isEnded   => 'bg-gray-200 text-gray-700 border-gray-400',
                        default    => 'bg-gray-200 text-gray-700 border-gray-400',
                    };

                    $statusIcon = match(true) {
                        $isPastDue => 'alert-circle-outline',
                        $isGrace   => 'time-outline',
                        $isTrial   => 'hourglass-outline',
                        $isActive  => 'checkmark-circle-outline',
                        $isEnded   => 'close-circle-outline',
                        default    => 'ellipse-outline',
                    };

                    $iconBg = match(true) {
                        $isPastDue => 'bg-red-700',
                        $isGrace   => 'bg-amber-600',
                        $isTrial   => 'bg-blue-700',
                        $isActive  => 'bg-teal-700',
                        $isEnded   => 'bg-gray-500',
                        default    => 'bg-gray-500',
                    };

                    $renewalDate = match(true) {
                        $isGrace && $subscription->ends_at !== null       => $subscription->ends_at->format('d/m/Y'),
                        $isTrial && $subscription->trial_ends_at !== null => $subscription->trial_ends_at->format('d/m/Y'),
                        $subscription->ends_at !== null                   => $subscription->ends_at->format('d/m/Y'),
                        default                                           => null,
                    };

                    // Trial progress
                    $trialProgress  = 0;
                    $trialLeft      = 0;
                    $trialLeftHuman = '';

                    if ($isTrial && $subscription->trial_ends_at) {
                        $trialTotal    = max(1, $subscription->created_at->diffInDays($subscription->trial_ends_at));
                        $trialUsed     = min($trialTotal, $subscription->created_at->diffInDays(now()));
                        $trialLeft     = max(0, (int) now()->diffInDays($subscription->trial_ends_at, false));
                        $trialProgress = min(100, (int) round(($trialUsed / $trialTotal) * 100));

                        $trialLeftHuman = match(true) {
                            $trialLeft <= 0  => 'Expire aujourd\'hui',
                            $trialLeft === 1 => 'Dernier jour !',
                            $trialLeft <= 3  => 'Plus que ' . $trialLeft . ' jours',
                            $trialLeft <= 7  => $trialLeft . ' jours restants',
                            default          => 'Fin le ' . $subscription->trial_ends_at->translatedFormat('d M'),
                        };
                    }

                    // Grace progress
                    $graceProgress = 0;
                    $graceDaysLeft = 0;

                    if ($isGrace && $subscription->ends_at) {
                        $graceDaysLeft  = max(0, (int) now()->diffInDays($subscription->ends_at, false));
                        $graceDaysTotal = 30;
                        $graceProgress  = min(100, (int) round((($graceDaysTotal - $graceDaysLeft) / $graceDaysTotal) * 100));
                    }
                @endphp

                {{-- Alert banners --}}
                @if($isPastDue)
                    <div class="flex items-start gap-4 px-5 py-5 mb-5 bg-red-50 border-2 border-red-400 rounded-2xl fade-up delay-1">
                        <div class="shrink-0 w-10 h-10 rounded-full bg-red-200 flex items-center justify-center mt-0.5">
                            <svg class="w-5 h-5 text-red-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-base font-extrabold text-red-900">⚠ Paiement en échec</p>
                            <p class="text-sm font-medium text-red-800 mt-1">Votre dernier paiement a échoué. Veuillez mettre à jour votre carte bancaire ci-dessous pour éviter la suspension de votre accès.</p>
                        </div>
                    </div>
                @elseif($isGrace)
                    <div class="flex items-start gap-4 px-5 py-5 mb-5 bg-amber-50 border-2 border-amber-400 rounded-2xl fade-up delay-1">
                        <div class="shrink-0 w-10 h-10 rounded-full bg-amber-200 flex items-center justify-center mt-0.5">
                            <svg class="w-5 h-5 text-amber-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-base font-extrabold text-amber-900">Abonnement résilié – accès encore actif</p>
                            <p class="text-sm font-medium text-amber-800 mt-1">Vous conservez votre accès jusqu'au <strong>{{ $subscription->ends_at->format('d/m/Y') }}</strong>. Reprenez votre abonnement avant cette date pour ne rien perdre.</p>
                        </div>
                    </div>
                @endif

                {{-- Main subscription card --}}
                <div class="bg-white rounded-2xl border-2 border-gray-200 shadow-sm overflow-hidden mb-5 fade-up delay-2">

                    {{-- Card header --}}
                    <div class="px-6 py-5 {{ $isEnded ? 'border-b-0' : 'border-b-2 border-gray-200' }} flex items-center gap-4">
                        <div class="shrink-0 rounded-xl {{ $iconBg }} flex items-center justify-center {{ $isActive ? 'pulse-active' : '' }}"
                             style="width:52px;height:52px;{{ $isEnded ? 'filter:grayscale(60%);opacity:.75' : '' }}">
                            <ion-icon name="{{ $statusIcon }}" class="text-white text-2xl"></ion-icon>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 flex-wrap">
                                <h2 class="text-lg font-extrabold {{ $isEnded ? 'text-gray-500' : 'text-gray-900' }}">{{ $plan->name }}</h2>
                                <span class="inline-flex items-center gap-1.5 text-sm font-bold px-3 py-1 rounded-full border-2 {{ $statusColor }}">
                                @if($isActive)
                                        <span class="w-2 h-2 rounded-full bg-teal-700 inline-block"></span>
                                    @endif
                                    {{ $statusLabel }}
                            </span>
                            </div>
                            <p class="text-base {{ $isEnded ? 'text-gray-400' : 'text-gray-600' }} font-semibold mt-0.5">{{ $plan->price() }} / mois</p>
                        </div>
                    </div>

                    @if($isEnded)
                        {{-- ══════════════════════════════════════════════════
                             EXPIRED STATE — hide all details, focus on re-sub
                        ══════════════════════════════════════════════════ --}}
                        <div class="px-8 py-10 flex flex-col items-center text-center">

                            {{-- Icon --}}
                            <div class="w-20 h-20 rounded-3xl bg-gray-100 border-2 border-gray-200
                                    flex items-center justify-center mb-6">
                                <ion-icon name="lock-closed-outline" class="text-4xl text-gray-400"></ion-icon>
                            </div>

                            {{-- Headline --}}
                            <h3 class="text-xl font-extrabold text-gray-900 mb-2">
                                Votre abonnement a expiré
                            </h3>

                            {{-- Ended date --}}
                            @if($renewalDate)
                                <p class="text-sm font-semibold text-gray-500 mb-1">
                                    Accès terminé le
                                    <strong class="text-red-700">{{ $renewalDate }}</strong>
                                </p>
                            @endif

                            {{-- What they've lost --}}
                            <p class="text-base text-gray-600 max-w-sm mb-8 mt-3 leading-relaxed">
                                Vous n'avez plus accès aux cours Référence Pilates.
                                Réabonnez-vous pour retrouver immédiatement l'accès complet à tout le contenu.
                            </p>

                            {{-- What they get back — feature list --}}
                            <div class="w-full max-w-sm bg-gray-50 border-2 border-gray-200 rounded-2xl
                                    divide-y-2 divide-gray-200 mb-8 text-left">
                                <div class="flex items-center gap-3 px-5 py-4">
                                    <div class="shrink-0 w-8 h-8 rounded-lg bg-teal-100 flex items-center justify-center">
                                        <ion-icon name="checkmark-outline" class="text-teal-700 text-base"></ion-icon>
                                    </div>
                                    <p class="text-sm font-bold text-gray-800">Accès illimité à tous les cours</p>
                                </div>
                                <div class="flex items-center gap-3 px-5 py-4">
                                    <div class="shrink-0 w-8 h-8 rounded-lg bg-teal-100 flex items-center justify-center">
                                        <ion-icon name="checkmark-outline" class="text-teal-700 text-base"></ion-icon>
                                    </div>
                                    <p class="text-sm font-bold text-gray-800">Nouveaux contenus chaque semaine</p>
                                </div>
                                <div class="flex items-center gap-3 px-5 py-4">
                                    <div class="shrink-0 w-8 h-8 rounded-lg bg-teal-100 flex items-center justify-center">
                                        <ion-icon name="checkmark-outline" class="text-teal-700 text-base"></ion-icon>
                                    </div>
                                    <p class="text-sm font-bold text-gray-800">Résiliable à tout moment</p>
                                </div>
                            </div>

                            {{-- Price reminder --}}
                            <p class="text-sm text-gray-500 font-semibold mb-4">
                                À partir de <strong class="text-gray-900">{{ $plan->price() }}</strong> / mois
                            </p>

                            {{-- Primary CTA --}}
                            <a href="{{ route('checkout.index') }}"
                               class="w-full max-w-sm flex items-center justify-center gap-3
                                  py-4 px-6 bg-teal-700 hover:bg-teal-800
                                  text-white text-base font-extrabold rounded-2xl
                                  transition-all duration-200 shadow-lg shadow-teal-900/20
                                  hover:-translate-y-0.5 active:translate-y-0 mb-3">
                                <ion-icon name="refresh-outline" class="text-xl"></ion-icon>
                                Me réabonner maintenant
                            </a>

                            {{-- Secondary — contact support --}}
                            <a href="{{ route('dashboard.contacts.index') }}"
                               class="text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors">
                                Besoin d'aide ? Contacter le support →
                            </a>

                        </div>

                    @else
                        {{-- ══════════════════════════════════════════════════
                             NORMAL STATES — active / trial / grace / past-due
                        ══════════════════════════════════════════════════ --}}

                        {{-- Details grid --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-px bg-gray-200">
                            <div class="bg-white px-6 py-5">
                                <p class="a11y-label mb-1.5">Souscrit le</p>
                                <p class="a11y-value">{{ $subscription->created_at?->format('d/m/Y') ?? '—' }}</p>
                            </div>
                            <div class="bg-white px-6 py-5">
                                <p class="a11y-label mb-1.5">
                                    @if($isGrace)    Accès jusqu'au
                                    @elseif($isTrial) Fin de l'essai
                                    @else             Prochain renouvellement
                                    @endif
                                </p>
                                @if($renewalDate)
                                    <p class="a11y-value {{ $isGrace ? 'text-red-800' : 'text-gray-900' }}">{{ $renewalDate }}</p>
                                @else
                                    <p class="a11y-value text-gray-500">Automatique</p>
                                @endif
                            </div>
                            <div class="bg-white px-6 py-5">
                                <p class="a11y-label mb-1.5">Montant mensuel</p>
                                <p class="a11y-value">{{ $plan->price() }}<span class="text-sm text-gray-500 font-normal"> /mois</span></p>
                            </div>
                        </div>

                        {{-- Trial progress bar --}}
                        @if($isTrial && $subscription->trial_ends_at)
                            <div class="px-6 py-5 border-t-2 border-gray-200 bg-blue-50">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-blue-700 dot-blink inline-block"></span>
                                        <p class="text-base font-extrabold text-blue-900">Essai gratuit en cours</p>
                                    </div>
                                    <span class="text-sm font-bold text-blue-900 bg-blue-200 px-3 py-1 rounded-full border border-blue-400">
                                    {{ $trialLeftHuman }}
                                </span>
                                </div>
                                <div class="h-3 bg-blue-200 rounded-full overflow-hidden border border-blue-300">
                                    <div class="h-full bg-blue-700 rounded-full" style="width: {{ $trialProgress }}%"></div>
                                </div>
                                <p class="text-sm font-medium text-blue-900 mt-2.5">
                                    Votre premier prélèvement de <strong>{{ $plan->price() }}</strong> aura lieu le <strong>{{ $subscription->trial_ends_at->format('d/m/Y') }}</strong>.
                                </p>
                            </div>
                        @endif

                        {{-- Grace progress bar --}}
                        @if($isGrace && $subscription->ends_at)
                            <div class="px-6 py-5 border-t-2 border-gray-200 bg-amber-50">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-base font-extrabold text-amber-900">Période de grâce</p>
                                    <span class="text-sm font-bold text-amber-900 bg-amber-200 px-3 py-1 rounded-full border border-amber-400">
                                    @if($graceDaysLeft === 0) Expire aujourd'hui
                                        @elseif($graceDaysLeft === 1) Dernier jour !
                                        @else {{ $graceDaysLeft }} jours restants
                                        @endif
                                </span>
                                </div>
                                <div class="h-3 bg-amber-200 rounded-full overflow-hidden border border-amber-300">
                                    <div class="h-full bg-amber-600 rounded-full" style="width: {{ $graceProgress }}%"></div>
                                </div>
                                <p class="text-sm font-medium text-amber-900 mt-2.5">
                                    Sans reprise, votre accès s'arrête définitivement le <strong>{{ $subscription->ends_at->format('d/m/Y') }}</strong>.
                                </p>
                            </div>
                        @endif

                        {{-- Active — next payment banner --}}
                        @if($isActive && !$isPastDue)
                            <div class="px-6 py-4 border-t-2 border-gray-200 bg-teal-50 flex items-center justify-between gap-4 flex-wrap">
                                <div class="flex items-center gap-3">
                                    <ion-icon name="card-outline" class="text-teal-800 text-xl shrink-0"></ion-icon>
                                    <p class="text-sm font-bold text-teal-900">
                                        @if($renewalDate)
                                            Prochain prélèvement de <strong>{{ $plan->price() }}</strong> le <strong>{{ $renewalDate }}</strong>
                                        @else
                                            Renouvellement automatique — <strong>{{ $plan->price() }}/mois</strong>
                                        @endif
                                    </p>
                                </div>
                                <span class="text-xs font-extrabold text-teal-900 bg-teal-200 px-3 py-1.5 rounded-full border border-teal-400 whitespace-nowrap">
                                Auto-renouvelé
                            </span>
                            </div>
                        @endif

                        {{-- Past due — update CTA --}}
                        @if($isPastDue && $setupIntent)
                            <div class="px-6 py-4 border-t-2 border-gray-200 bg-red-50 flex items-center justify-between gap-4 flex-wrap">
                                <p class="text-sm font-bold text-red-900">Mettez à jour votre carte pour rétablir l'accès.</p>
                                <button id="open-card-modal-pastdue"
                                        class="action-btn flex items-center gap-2 text-sm font-extrabold text-white
                                           bg-red-700 hover:bg-red-800 px-5 py-2.5 rounded-xl transition-colors">
                                    <ion-icon name="card-outline" class="text-base"></ion-icon>
                                    Mettre à jour ma carte
                                </button>
                            </div>
                        @endif

                        {{-- Action row --}}
                        @if($isGrace || $isTrial || $isActive)
                            <div class="px-6 py-5 border-t-2 border-gray-200 flex items-center justify-end gap-3">
                                @if($isGrace)
                                    <button id="open-resume-modal"
                                            class="action-btn flex items-center gap-2 text-sm font-extrabold text-white
                                               bg-teal-700 hover:bg-teal-800 px-6 py-3 rounded-xl transition-colors shadow-sm">
                                        <ion-icon name="refresh-outline" class="text-base"></ion-icon>
                                        Reprendre l'abonnement
                                    </button>
                                @elseif($isTrial || $isActive)
                                    <button id="open-cancel-modal"
                                            class="action-btn flex items-center gap-2 text-sm font-bold text-gray-700
                                               bg-gray-200 hover:bg-gray-300 border-2 border-gray-300
                                               px-6 py-3 rounded-xl transition-colors">
                                        <ion-icon name="close-outline" class="text-base"></ion-icon>
                                        Résilier l'abonnement
                                    </button>
                                @endif
                            </div>
                        @endif

                    @endif {{-- end @if($isEnded) / @else --}}

                </div>

            @else
                <div class="bg-white rounded-2xl border-2 border-gray-200 shadow-sm p-16 text-center mb-6 fade-up delay-2">
                    <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-5">
                        <ion-icon name="card-outline" class="text-4xl text-gray-400"></ion-icon>
                    </div>
                    <p class="text-lg font-extrabold text-gray-600">Aucun abonnement actif</p>
                    <p class="text-base text-gray-500 mt-2">Contactez le support si vous pensez qu'il s'agit d'une erreur.</p>
                </div>
            @endif

            {{-- PAYMENT METHOD CARD --}}
            <div class="bg-white rounded-2xl border-2 border-gray-200 shadow-sm overflow-hidden mb-5 fade-up delay-3">

                <div class="flex items-center gap-4 px-6 py-5 border-b-2 border-gray-200">
                    <div class="shrink-0 w-12 h-12 rounded-xl bg-gray-800 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-lg font-extrabold text-gray-900">Moyen de paiement</h2>
                        <p class="text-sm text-gray-600 mt-0.5">Carte utilisée pour le renouvellement automatique.</p>
                    </div>
                    @if($setupIntent)
                        <button id="open-card-modal"
                                class="action-btn flex items-center gap-2 text-sm font-extrabold text-teal-900
                                   bg-teal-100 hover:bg-teal-200 border-2 border-teal-400
                                   px-4 py-2.5 rounded-xl transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Modifier
                        </button>
                    @endif
                </div>

                <div class="px-6 py-6">
                    @if($paymentMethod)
                        @if($paymentMethod['expired'])
                            <div class="flex items-start gap-4 px-5 py-4 mb-5 rounded-xl bg-red-50 border-2 border-red-400">
                                <svg class="w-5 h-5 text-red-900 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm font-bold text-red-900">Votre carte est <strong>expirée</strong>. Veuillez la mettre à jour immédiatement pour éviter toute interruption de service.</p>
                            </div>
                        @elseif($paymentMethod['expiring_soon'])
                            <div class="flex items-start gap-4 px-5 py-4 mb-5 rounded-xl bg-amber-50 border-2 border-amber-400">
                                <svg class="w-5 h-5 text-amber-900 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm font-bold text-amber-900">Votre carte expire bientôt (<strong>{{ $paymentMethod['exp_month'] }}/{{ $paymentMethod['exp_year'] }}</strong>). Pensez à la mettre à jour.</p>
                            </div>
                        @endif

                        {{-- Visual card --}}
                        <div class="relative w-full max-w-sm rounded-2xl p-6 bg-gradient-to-br from-gray-700 to-gray-900 text-white shadow-xl select-none">
                            <div class="flex items-center justify-between mb-8">
                                <p class="text-sm font-extrabold tracking-widest uppercase text-white/80">{{ $paymentMethod['brand'] }}</p>
                                <div class="flex">
                                    <div class="w-8 h-8 rounded-full bg-red-500 opacity-85"></div>
                                    <div class="w-8 h-8 rounded-full bg-orange-400 opacity-85 -ml-4"></div>
                                </div>
                            </div>
                            <p class="text-xl font-bold tracking-[0.35em] mb-6">•••• •••• •••• {{ $paymentMethod['last4'] }}</p>
                            <div class="flex items-end justify-between">
                                <div>
                                    <p class="text-xs text-white/60 uppercase tracking-widest mb-1 font-semibold">Expire</p>
                                    <p class="text-base font-extrabold {{ $paymentMethod['expired'] ? 'text-red-300' : 'text-white' }}">
                                        {{ $paymentMethod['exp_month'] }} / {{ $paymentMethod['exp_year'] }}
                                    </p>
                                </div>
                                <span class="text-sm font-extrabold px-3 py-1.5 rounded-full
                                {{ $paymentMethod['expired']
                                    ? 'bg-red-500/30 text-red-200 ring-1 ring-red-400'
                                    : ($paymentMethod['expiring_soon']
                                        ? 'bg-amber-500/30 text-amber-200 ring-1 ring-amber-400'
                                        : 'bg-teal-500/30 text-teal-200 ring-1 ring-teal-400') }}">
                                {{ $paymentMethod['expired'] ? '✗ Expirée' : ($paymentMethod['expiring_soon'] ? '⚠ Expire bientôt' : '✓ Active') }}
                            </span>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-4 py-4">
                            <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                            </div>
                            <p class="text-base text-gray-600 font-semibold">Aucun moyen de paiement enregistré.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Help --}}
            <div class="flex items-center gap-5 p-6 bg-white border-2 border-gray-200 rounded-2xl shadow-sm fade-up delay-4">
                <div class="shrink-0 w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center">
                    <ion-icon name="help-circle-outline" class="text-gray-600 text-2xl"></ion-icon>
                </div>
                <div class="flex-1">
                    <p class="text-base font-extrabold text-gray-900">Besoin d'aide ?</p>
                    <p class="text-sm text-gray-600 mt-0.5">Pour toute question sur votre abonnement ou votre facturation, notre équipe est disponible.</p>
                </div>
                <a href="{{ route('dashboard.contacts.index') }}"
                   class="shrink-0 flex items-center gap-2 text-sm font-extrabold text-teal-900
                      bg-teal-100 hover:bg-teal-200 border-2 border-teal-400
                      px-4 py-2.5 rounded-xl transition-colors">
                    Nous contacter
                    <ion-icon name="arrow-forward-outline" class="text-base"></ion-icon>
                </a>
            </div>

        </div>
    </div>

    {{-- UPDATE CARD MODAL --}}
    @if($setupIntent)
        <div id="card-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
            <div id="card-modal-backdrop" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
            <div class="modal-panel relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">

                <div class="flex items-center gap-4 px-6 py-5 border-b-2 border-gray-200">
                    <div class="shrink-0 w-11 h-11 rounded-xl bg-gray-800 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-base font-extrabold text-gray-900">Mettre à jour la carte</h3>
                        <p class="text-sm text-gray-600 mt-0.5">Votre nouvelle carte sera utilisée pour les prochains prélèvements.</p>
                    </div>
                    <button id="close-card-modal"
                            class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors border border-gray-300">
                        <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="px-6 py-6">
                    <div id="update-card-errors"
                         class="hidden mb-4 flex items-center gap-3 text-sm font-bold text-red-900
                            bg-red-50 border-2 border-red-300 px-4 py-3.5 rounded-xl">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span id="update-card-errors-text"></span>
                    </div>

                    <form id="update-card-form" method="POST" action="{{ route('dashboard.billing.update', 1) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="payment_method" id="update-payment-method-input"/>

                        <div class="mb-5">
                            <label class="block text-sm font-extrabold uppercase tracking-widest text-gray-700 mb-2">Nom sur la carte</label>
                            <input id="update-card-holder" type="text"
                                   placeholder="Jean Dupont"
                                   value="{{ auth()->user()->name }}"
                                   class="block w-full text-base py-3.5 px-4 border-2 border-gray-300 rounded-xl
                                      text-gray-900 placeholder-gray-400 font-semibold
                                      focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors"/>
                        </div>

                        <div class="mb-7">
                            <label class="block text-sm font-extrabold uppercase tracking-widest text-gray-700 mb-2">Numéro de carte</label>
                            <div id="update-card-element"
                                 class="w-full py-4 px-4 border-2 border-gray-300 rounded-xl bg-white
                                    focus-within:ring-2 focus-within:ring-teal-500 focus-within:border-teal-500 transition-all"></div>
                        </div>

                        <div class="space-y-3">
                            <button type="submit" id="update-card-btn"
                                    class="w-full flex items-center justify-center gap-2 py-4 px-5
                                       bg-gray-900 hover:bg-gray-800 text-white text-base font-extrabold rounded-2xl transition-colors">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Enregistrer la nouvelle carte
                            </button>
                            <button type="button" id="close-card-modal-2"
                                    class="w-full py-3.5 text-base font-bold text-gray-600 hover:text-gray-800
                                       border-2 border-gray-200 rounded-2xl transition-colors text-center hover:bg-gray-50">
                                Annuler
                            </button>
                        </div>
                        <p class="text-sm text-center text-gray-500 font-semibold mt-4">🔒 Paiement 100 % sécurisé via Stripe</p>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- CANCEL MODAL --}}
    @if(!$subscriptions->isEmpty() && ($isTrial || $isActive))
        <div id="cancel-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
            <div id="cancel-modal-backdrop" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
            <div class="modal-panel relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">

                <div class="flex items-center gap-2 px-6 pt-6 pb-0">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-gray-900 flex items-center justify-center text-white text-sm font-extrabold" id="step-1-dot">1</div>
                        <span class="text-sm font-extrabold text-gray-800" id="step-1-label">Confirmation</span>
                    </div>
                    <div class="flex-1 h-0.5 bg-gray-300 mx-2"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm font-extrabold" id="step-2-dot">2</div>
                        <span class="text-sm font-extrabold text-gray-400" id="step-2-label">Résiliation</span>
                    </div>
                </div>

                <div id="modal-step-1" class="px-6 pt-7 pb-7">
                    <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-5">
                        <ion-icon name="alert-circle-outline" class="text-4xl text-gray-600"></ion-icon>
                    </div>
                    <h3 class="text-xl font-extrabold text-gray-900 text-center mb-3">Voulez-vous vraiment résilier ?</h3>
                    <p class="text-base text-gray-600 text-center mb-2">
                        Vous perdrez l'accès à tous les cours Référence Pilates
                        @if($renewalDate)
                            le <strong class="text-gray-900">{{ $renewalDate }}</strong>.
                        @else
                            à la fin de votre période en cours.
                        @endif
                    </p>
                    <p class="text-sm text-gray-500 text-center mb-7">Votre abonnement restera actif jusqu'à la fin de la période déjà payée.</p>
                    <div class="space-y-3">
                        <button id="close-cancel-modal"
                                class="w-full py-4 px-5 bg-gray-900 hover:bg-gray-800 text-white text-base font-extrabold rounded-2xl transition-colors">
                            Conserver mon abonnement
                        </button>
                        <button id="go-to-step-2"
                                class="w-full py-3.5 px-5 text-base font-bold text-gray-600 hover:text-gray-800
                                   border-2 border-gray-200 rounded-2xl transition-colors text-center hover:bg-gray-50">
                            Continuer vers la résiliation →
                        </button>
                    </div>
                </div>

                <div id="modal-step-2" class="hidden px-6 pt-7 pb-7">
                    <div class="w-16 h-16 rounded-2xl bg-red-100 flex items-center justify-center mx-auto mb-5">
                        <ion-icon name="close-circle-outline" class="text-4xl text-red-600"></ion-icon>
                    </div>
                    <h3 class="text-xl font-extrabold text-gray-900 text-center mb-3">Dernière confirmation</h3>
                    <p class="text-base text-gray-600 text-center mb-7">
                        En confirmant, votre abonnement sera résilié et <strong>ne sera pas renouvelé</strong>.
                        Aucun remboursement ne sera effectué pour la période en cours.
                    </p>
                    <div class="space-y-3">
                        <button id="close-cancel-modal-2"
                                class="w-full py-4 px-5 bg-gray-900 hover:bg-gray-800 text-white text-base font-extrabold rounded-2xl transition-colors">
                            Non, conserver mon abonnement
                        </button>
                        <form id="cancel-form" action="{{ route('dashboard.cancel', $subscription->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" id="cancel-submit-btn"
                                    class="w-full py-3.5 px-5 text-base font-extrabold text-red-700 hover:text-red-900
                                       border-2 border-red-300 hover:border-red-500 bg-red-50 hover:bg-red-100
                                       rounded-2xl transition-colors text-center flex items-center justify-center gap-2">
                                Oui, résilier définitivement
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    @endif

    {{-- RESUME MODAL --}}
    @if(!$subscriptions->isEmpty() && $isGrace)
        <div id="resume-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
            <div id="resume-modal-backdrop" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
            <div class="modal-panel relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">

                <div class="px-6 pt-8 pb-0 flex flex-col items-center text-center">
                    <div class="rounded-2xl bg-teal-100 flex items-center justify-center mb-5" style="width:72px;height:72px">
                        <ion-icon name="refresh-circle-outline" class="text-5xl text-teal-700"></ion-icon>
                    </div>
                    <h3 class="text-xl font-extrabold text-gray-900 mb-3">Reprendre votre abonnement</h3>
                    <p class="text-base text-gray-600 mb-2">
                        Votre abonnement sera immédiatement réactivé et se renouvellera automatiquement.
                    </p>
                    @if($subscription->ends_at)
                        <p class="text-sm font-extrabold text-teal-800 bg-teal-100 border border-teal-300 px-4 py-2 rounded-full mt-1 mb-2">
                            Accès garanti jusqu'au {{ $subscription->ends_at->format('d/m/Y') }} et au-delà
                        </p>
                    @endif
                </div>

                <div class="mx-6 my-6 bg-gray-50 border-2 border-gray-200 rounded-2xl divide-y-2 divide-gray-200">
                    <div class="flex items-center justify-between px-5 py-4">
                        <span class="text-sm text-gray-600 font-bold">Plan</span>
                        <span class="text-sm font-extrabold text-gray-900">{{ $plan->name }}</span>
                    </div>
                    <div class="flex items-center justify-between px-5 py-4">
                        <span class="text-sm text-gray-600 font-bold">Montant</span>
                        <span class="text-sm font-extrabold text-gray-900">{{ $plan->price() }} / mois</span>
                    </div>
                    @if($subscription->ends_at)
                        <div class="flex items-center justify-between px-5 py-4">
                            <span class="text-sm text-gray-600 font-bold">Prochain renouvellement</span>
                            <span class="text-sm font-extrabold text-teal-800">{{ $subscription->ends_at->format('d/m/Y') }}</span>
                        </div>
                    @endif
                </div>

                <div class="px-6 pb-7 space-y-3">
                    <form id="resume-form" action="{{ route('dashboard.resume', $subscription->id) }}" method="POST">
                        @csrf @method('PUT')
                        <button type="submit" id="resume-submit-btn"
                                class="w-full flex items-center justify-center gap-2 py-4 px-5
                                   bg-teal-700 hover:bg-teal-800 text-white text-base font-extrabold
                                   rounded-2xl transition-colors shadow-sm">
                            <ion-icon name="refresh-outline" class="text-lg"></ion-icon>
                            <span>Oui, reprendre mon abonnement</span>
                        </button>
                    </form>
                    <button id="close-resume-modal"
                            class="w-full py-3.5 text-base font-bold text-gray-600 hover:text-gray-800
                               border-2 border-gray-200 rounded-2xl transition-colors text-center hover:bg-gray-50">
                        Annuler
                    </button>
                </div>

            </div>
        </div>
    @endif

    @push('scripts')
        @if($setupIntent)
            <script src="https://js.stripe.com/v3/"></script>
        @endif
        <script>
            document.addEventListener('DOMContentLoaded', () => {

                const $ = id => document.getElementById(id);

                function openModal(id)  { $(id)?.classList.remove('hidden'); }
                function closeModal(id) { $(id)?.classList.add('hidden'); }

                function lockBtn(btn, label = 'Traitement…', spinnerCls = 'spinner') {
                    if (!btn || btn.disabled) return;
                    btn.disabled = true;
                    btn.classList.add('loading');
                    btn.dataset.originalHtml = btn.innerHTML;
                    btn.innerHTML = `<span class="${spinnerCls}" role="status" aria-label="Chargement"></span><span>${label}</span>`;
                }

                function unlockBtn(btn) {
                    if (!btn || !btn.dataset.originalHtml) return;
                    btn.disabled = false;
                    btn.classList.remove('loading');
                    btn.innerHTML = btn.dataset.originalHtml;
                    delete btn.dataset.originalHtml;
                }

                // ── Stripe card modal ──────────────────────────────────
                @if($setupIntent)

                const stripe   = Stripe('{{ config("cashier.key") }}');
                const elements = stripe.elements({ locale: 'fr' });
                let cardEl = null, cardMounted = false;

                const errBox = $('update-card-errors');
                const errTxt = $('update-card-errors-text');

                function showErr(msg) { errTxt.textContent = msg; errBox.classList.remove('hidden'); }
                function hideErr()    { errBox.classList.add('hidden'); }

                function mountCard() {
                    if (cardMounted) return;
                    cardEl = elements.create('card', {
                        hidePostalCode: true,
                        disableLink: true,
                        style: {
                            base: {
                                iconColor: '#0d9488',
                                color: '#111827',
                                fontFamily: 'Nunito, sans-serif',
                                fontWeight: '600',
                                fontSize: '16px',
                                '::placeholder': { color: '#9ca3af' },
                            },
                            invalid: { iconColor: '#dc2626', color: '#dc2626' },
                        },
                    });
                    cardEl.mount('#update-card-element');
                    cardMounted = true;
                    cardEl.addEventListener('change', e => e.error ? showErr(e.error.message) : hideErr());
                }

                function openCardModal() {
                    openModal('card-modal');
                    setTimeout(mountCard, 60);
                }

                $('open-card-modal')?.addEventListener('click', openCardModal);
                $('open-card-modal-pastdue')?.addEventListener('click', openCardModal);
                $('close-card-modal')?.addEventListener('click',    () => closeModal('card-modal'));
                $('close-card-modal-2')?.addEventListener('click',  () => closeModal('card-modal'));
                $('card-modal-backdrop')?.addEventListener('click', () => closeModal('card-modal'));

                $('update-card-form')?.addEventListener('submit', async e => {
                    e.preventDefault();
                    const btn     = $('update-card-btn');
                    const pmInput = $('update-payment-method-input');
                    const holder  = $('update-card-holder');
                    const secret  = '{{ $setupIntent->client_secret }}';

                    hideErr();
                    if (!cardEl)            { showErr("Le formulaire de carte n'est pas initialisé. Veuillez réessayer."); return; }
                    if (!holder.value.trim()) { showErr('Veuillez saisir le nom figurant sur votre carte.'); holder.focus(); return; }

                    lockBtn(btn, 'Vérification en cours…', 'spinner');

                    const { setupIntent, error } = await stripe.confirmCardSetup(secret, {
                        payment_method: { card: cardEl, billing_details: { name: holder.value.trim() } },
                    });

                    if (error) { showErr(error.message); unlockBtn(btn); return; }

                    pmInput.value = setupIntent.payment_method;
                    lockBtn(btn, 'Enregistrement…', 'spinner');
                    e.target.submit();
                });

                @endif

                // ── Cancel modal ───────────────────────────────────────
                $('open-cancel-modal')?.addEventListener('click', () => openModal('cancel-modal'));

                function closeCancelModal() { closeModal('cancel-modal'); resetCancelModal(); }

                $('cancel-modal-backdrop')?.addEventListener('click',  closeCancelModal);
                $('close-cancel-modal')?.addEventListener('click',     closeCancelModal);
                $('close-cancel-modal-2')?.addEventListener('click',   closeCancelModal);

                $('go-to-step-2')?.addEventListener('click', () => {
                    $('modal-step-1').classList.add('hidden');
                    $('modal-step-2').classList.remove('hidden');
                    const d = $('step-2-dot'), l = $('step-2-label');
                    d?.classList.replace('bg-gray-200', 'bg-gray-900');
                    d?.classList.replace('text-gray-500', 'text-white');
                    l?.classList.replace('text-gray-400', 'text-gray-800');
                });

                $('cancel-form')?.addEventListener('submit', e => {
                    const btn = $('cancel-submit-btn');
                    if (btn?.disabled) { e.preventDefault(); return; }
                    lockBtn(btn, 'Résiliation en cours…', 'spinner spinner-red');
                });

                function resetCancelModal() {
                    $('modal-step-1')?.classList.remove('hidden');
                    $('modal-step-2')?.classList.add('hidden');
                    const d = $('step-2-dot'), l = $('step-2-label');
                    d?.classList.replace('bg-gray-900', 'bg-gray-200');
                    d?.classList.replace('text-white', 'text-gray-500');
                    l?.classList.replace('text-gray-800', 'text-gray-400');
                    unlockBtn($('cancel-submit-btn'));
                }

                // ── Resume modal ───────────────────────────────────────
                $('open-resume-modal')?.addEventListener('click',     () => openModal('resume-modal'));
                $('close-resume-modal')?.addEventListener('click',    () => closeModal('resume-modal'));
                $('resume-modal-backdrop')?.addEventListener('click', () => closeModal('resume-modal'));

                $('resume-form')?.addEventListener('submit', e => {
                    const btn = $('resume-submit-btn');
                    if (btn?.disabled) { e.preventDefault(); return; }
                    lockBtn(btn, 'Réactivation en cours…', 'spinner spinner-teal');
                });

            });
        </script>
    @endpush
</x-layouts.client>
