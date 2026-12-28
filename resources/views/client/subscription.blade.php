<x-layouts.client>

    <div class="min-h-screen pb-40">
        <div class="mx-auto px-5 xl:px-12 pt-12 pb-24">

            {{-- PAGE HEADER --}}
            <div class="mb-8 fade-up">
                <p class="rp-label mb-2">Mon espace</p>
                <h1 class="rp-heading rp-heading--sm">Mon abonnement</h1>
                <p class="rp-body-text mt-2">Gérez votre abonnement et vos informations de facturation.</p>
            </div>

            {{-- Flash success --}}
            @if(session('success'))
                <div class="flex items-center gap-4 px-5 py-4 mb-6 bg-teal-50 border border-teal-200 rounded-2xl fade-up">
                    <div class="shrink-0 w-9 h-9 rounded-full bg-teal-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-teal-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <p class="rp-body-text rp-body-text--sm font-semibold text-teal-900">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Flash error --}}
            @if($errors->any())
                <div class="flex items-center gap-4 px-5 py-4 mb-6 bg-red-50 border border-red-200 rounded-2xl fade-up">
                    <div class="shrink-0 w-9 h-9 rounded-full bg-red-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="rp-body-text rp-body-text--sm font-semibold text-red-900">{{ $errors->first() }}</p>
                </div>
            @endif

            {{-- VIP banner --}}
            @if($vipActive)
                <div class="flex items-center gap-4 p-5 mb-6 bg-teal-50 border border-teal-200 rounded-2xl fade-up delay-1">
                    <div class="shrink-0 w-11 h-11 rounded-xl bg-teal-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v10H4V12M22 7H2v5h20V7zM12 22V7M12 7H7.5a2.5 2.5 0 010-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 000-5C13 2 12 7 12 7z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="rp-body-text rp-body-text--sm font-semibold text-teal-900">Accès offert actif</p>
                        <p class="rp-body-text rp-body-text--sm text-teal-800 mt-0.5">
                            Expire le <strong>{{ $vipExpiresAt }}</strong> — encore <strong>{{ $vipDaysLeft }} jour(s)</strong>.
                        </p>
                    </div>
                    <span class="shrink-0 rp-body-text rp-body-text--sm font-semibold text-teal-900 bg-teal-100 px-4 py-1.5 rounded-full border border-teal-300">
                        {{ $vipDaysLeft }}j restants
                    </span>
                </div>
            @endif

            {{-- SUBSCRIPTION BLOCK --}}
            @if($subscription)

                {{-- ── Alert banners ────────────────────────────────────── --}}
                @if($isPastDue)
                    <div class="flex items-start gap-4 px-5 py-5 mb-5 bg-red-50 border border-red-200 rounded-2xl fade-up delay-1">
                        <div class="shrink-0 w-9 h-9 rounded-full bg-red-100 flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="rp-body-text rp-body-text--sm font-semibold text-red-900">⚠ Paiement en échec</p>
                            <p class="rp-body-text rp-body-text--sm text-red-800 mt-1">Votre dernier paiement a échoué. Veuillez mettre à jour votre carte bancaire ci-dessous pour éviter la suspension de votre accès.</p>
                        </div>
                    </div>

                @elseif($isGrace)
                    <div class="flex items-start gap-4 px-5 py-5 mb-5 bg-amber-50 border border-amber-200 rounded-2xl fade-up delay-1">
                        <div class="shrink-0 w-9 h-9 rounded-full bg-amber-100 flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="rp-body-text rp-body-text--sm font-semibold text-amber-900">Abonnement résilié – accès encore actif</p>
                            <p class="rp-body-text rp-body-text--sm text-amber-800 mt-1">Vous conservez votre accès jusqu'au <strong>{{ $subscription->ends_at->format('d/m/Y') }}</strong>. Reprenez votre abonnement avant cette date pour ne rien perdre.</p>
                        </div>
                    </div>

                @elseif($isManual)
                    <div class="flex items-start gap-4 px-5 py-5 mb-5 bg-purple-50 border border-purple-200 rounded-2xl fade-up delay-1">
                        <div class="shrink-0 w-9 h-9 rounded-full bg-purple-100 flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4 text-purple-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="rp-body-text rp-body-text--sm font-semibold text-purple-900">Accès offert par l'équipe</p>
                            <p class="rp-body-text rp-body-text--sm text-purple-800 mt-1">
                                @if($manualExpiresAt)
                                    Votre accès est actif jusqu'au <strong>{{ $manualExpiresAt }}</strong>
                                    @if($manualDaysLeft !== null)
                                        — encore <strong>{{ $manualDaysLeft }} jour(s)</strong>.
                                    @endif
                                @else
                                    Votre accès est actif sans date de fin définie.
                                @endif
                            </p>
                        </div>
                    </div>
                @endif

                {{-- ── Main subscription card ───────────────────────────── --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-5 fade-up delay-2">

                    {{-- Card header --}}
                    <div class="px-6 py-5 {{ $isEnded ? '' : 'border-b border-gray-100' }} flex items-center gap-4">
                        <div class="shrink-0 rounded-xl {{ $iconBg }} flex items-center justify-center {{ $isActive ? 'pulse-active' : '' }}"
                             style="width:48px;height:48px;{{ $isEnded ? 'filter:grayscale(60%);opacity:.7' : '' }}">
                            @if($isPastDue)
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @elseif($isGrace)
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @elseif($isTrial)
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3h14M5 21h14M7 3v4a5 5 0 005 5 5 5 0 005-5V3M7 21v-4a5 5 0 015-5 5 5 0 015 5v4"/></svg>
                            @elseif($isManual)
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @elseif($isActive)
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @else
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 flex-wrap">
                                <h2 class="rp-heading" style="font-size:15px;letter-spacing:0.06em;{{ $isEnded ? 'color:#7a6558' : '' }}">{{ $plan->name }}</h2>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-semibold {{ $statusColor }}"
                                      style="font-family:var(--rp-body);letter-spacing:0.06em;">
                                    @if($isActive)<span class="w-1.5 h-1.5 rounded-full bg-teal-700 inline-block"></span>@endif
                                    @if($isManual)<span class="w-1.5 h-1.5 rounded-full bg-purple-700 inline-block"></span>@endif
                                    {{ $statusLabel }}
                                </span>
                            </div>
                            <p class="rp-body-text rp-body-text--sm mt-0.5 {{ $isEnded ? 'text-gray-400' : '' }}">
                                @if($isManual)
                                    Accès administrateur
                                @else
                                    {{ $plan->price() }} / mois
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($isEnded)
                        {{-- ── EXPIRED STATE ──────────────────────────────── --}}
                        <div class="px-8 py-10 flex flex-col items-center text-center">
                            <div class="w-16 h-16 rounded-2xl bg-gray-100 border border-gray-200 flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                            </div>
                            <h3 class="rp-heading" style="font-size:17px;">Votre abonnement a expiré</h3>
                            @if($renewalDate)
                                <p class="rp-body-text rp-body-text--sm mt-2">Accès terminé le <strong class="text-red-700">{{ $renewalDate }}</strong></p>
                            @endif
                            <p class="rp-body-text mt-4 mb-8 max-w-sm">
                                Vous n'avez plus accès aux cours Référence Pilates. Réabonnez-vous pour retrouver immédiatement l'accès complet à tout le contenu.
                            </p>
                            <div class="w-full max-w-xs bg-gray-50 border border-gray-200 rounded-2xl divide-y divide-gray-200 mb-8 text-left">
                                @foreach(['Accès illimité à tous les cours', 'Nouveaux contenus chaque semaine', 'Résiliable à tout moment'] as $feat)
                                    <div class="flex items-center gap-3 px-5 py-3.5">
                                        <div class="shrink-0 w-7 h-7 rounded-lg bg-teal-50 flex items-center justify-center">
                                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        <p class="rp-body-text rp-body-text--sm">{{ $feat }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <p class="rp-vpage-title rp-body-text--sm text-3xl mb-5">
                                À partir de <strong class="text-gray-900">{{ $plan->price() }}</strong> / mois
                            </p>
                            <a href="{{ route('checkout.index') }}" class="rp-btn rp-btn--teal rp-btn--full max-w-xs">
                                <span class="rp-btn__main">Me réabonner maintenant</span>
                                <span class="rp-btn__sub">Retrouvez l'accès complet</span>
                            </a>
                            <a href="{{ route('dashboard.contacts.index') }}"
                               class="rp-body-text rp-body-text--sm mt-5 hover:text-gray-700 transition-colors">
                                Besoin d'aide ? Contacter le support →
                            </a>
                        </div>

                    @else
                        {{-- ── Details grid ───────────────────────────────── --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-100">
                            <div class="px-6 py-5">
                                <p class="rp-label mb-2" style="font-size:9px;">Souscrit le</p>
                                <p class="rp-body-text font-semibold text-gray-900">{{ $subscription->created_at?->format('d/m/Y') ?? '—' }}</p>
                            </div>
                            <div class="px-6 py-5">
                                <p class="rp-label mb-2" style="font-size:9px;">
                                    @if($isGrace)   Accès jusqu'au
                                    @elseif($isTrial) Fin de l'essai
                                    @elseif($isManual && $manualExpiresAt) Fin de l'accès offert
                                    @elseif($isManual) Accès
                                    @else Prochain renouvellement
                                    @endif
                                </p>
                                <p class="rp-body-text font-semibold {{ $isGrace ? 'text-red-700' : ($isManual ? 'text-purple-700' : 'text-gray-900') }}">
                                    @if($isManual && $manualExpiresAt)
                                        {{ $manualExpiresAt }}
                                    @elseif($isManual)
                                        Sans date de fin
                                    @else
                                        {{ $renewalDate ?? 'Automatique' }}
                                    @endif
                                </p>
                            </div>
                            <div class="px-6 py-5">
                                <p class="rp-label mb-2" style="font-size:9px;">Montant mensuel</p>
                                <p class="rp-body-text font-semibold text-gray-900">
                                    @if($isManual)
                                        <span class="text-purple-700">Offert</span>
                                    @else
                                        {{ $plan->price() }} <span class="text-gray-500 font-normal">/mois</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- ── Trial progress ──────────────────────────────── --}}
                        @if($isTrial && $subscription->trial_ends_at)
                            <div class="px-6 py-5 border-t border-gray-100 bg-blue-50">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-blue-700 dot-blink inline-block"></span>
                                        <p class="rp-body-text rp-body-text--sm font-semibold text-blue-900">Essai gratuit en cours</p>
                                    </div>
                                    <span class="rp-body-text rp-body-text--sm font-semibold text-blue-900 bg-blue-100 px-3 py-1 rounded-full border border-blue-300">
                                        {{ $trialLeftHuman }}
                                    </span>
                                </div>
                                <div class="h-2 bg-blue-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-700 rounded-full transition-all" style="width: {{ $trialProgress }}%"></div>
                                </div>
                                <p class="rp-body-text rp-body-text--sm text-blue-900 mt-2.5">
                                    Votre premier prélèvement de <strong>{{ $nextAmount ?? $plan->price() }}</strong> aura lieu le <strong>{{ $subscription->trial_ends_at->format('d/m/Y') }}</strong>.
                                </p>
                            </div>
                        @endif

                        {{-- ── Grace progress ──────────────────────────────── --}}
                        @if($isGrace && $subscription->ends_at)
                            <div class="px-6 py-5 border-t border-gray-100 bg-amber-50">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="rp-body-text rp-body-text--sm font-semibold text-amber-900">Période de grâce</p>
                                    <span class="rp-body-text rp-body-text--sm font-semibold text-amber-900 bg-amber-100 px-3 py-1 rounded-full border border-amber-300">
                                        @if($graceDaysLeft === 0) Expire aujourd'hui
                                        @elseif($graceDaysLeft === 1) Dernier jour !
                                        @else {{ $graceDaysLeft }} jours restants
                                        @endif
                                    </span>
                                </div>
                                <div class="h-2 bg-amber-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-amber-600 rounded-full transition-all" style="width: {{ $graceProgress }}%"></div>
                                </div>
                                <p class="rp-body-text rp-body-text--sm text-amber-900 mt-2.5">
                                    Sans reprise, votre accès s'arrête définitivement le <strong>{{ $subscription->ends_at->format('d/m/Y') }}</strong>.
                                </p>
                            </div>
                        @endif

                        {{-- ── Manual access progress ──────────────────────── --}}
                        @if($isManual && $manualExpiresAt)
                            <div class="px-6 py-5 border-t border-gray-100 bg-purple-50">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-purple-700 dot-blink inline-block"></span>
                                        <p class="rp-body-text rp-body-text--sm font-semibold text-purple-900">Accès offert en cours</p>
                                    </div>
                                    <span class="rp-body-text rp-body-text--sm font-semibold text-purple-900 bg-purple-100 px-3 py-1 rounded-full border border-purple-300">
                                        @if($manualDaysLeft === 0) Expire aujourd'hui
                                        @elseif($manualDaysLeft === 1) Dernier jour !
                                        @else {{ $manualDaysLeft }} jours restants
                                        @endif
                                    </span>
                                </div>
                                <div class="h-2 bg-purple-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-purple-600 rounded-full transition-all" style="width: {{ $manualProgress }}%"></div>
                                </div>
                                <p class="rp-body-text rp-body-text--sm text-purple-900 mt-2.5">
                                    Votre accès offert se termine le <strong>{{ $manualExpiresAt }}</strong>.
                                    Pensez à enregistrer votre carte ci-dessous pour continuer sans interruption.
                                </p>
                            </div>
                        @elseif($isManual && is_null($manualExpiresAt))
                            <div class="px-6 py-5 border-t border-gray-100 bg-purple-50">
                                <div class="flex items-center gap-3">
                                    <span class="w-2.5 h-2.5 rounded-full bg-purple-700 inline-block"></span>
                                    <p class="rp-body-text rp-body-text--sm font-semibold text-purple-900">Accès offert actif — sans date de fin</p>
                                </div>
                            </div>
                        @endif

                        {{-- ── Active next payment ─────────────────────────── --}}
                        @if($isActive && !$isPastDue && !$isManual)
                            <div class="px-6 py-4 border-t border-gray-100 bg-teal-50 flex items-center justify-between gap-4 flex-wrap">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-teal-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                    <p class="rp-body-text rp-body-text--sm text-teal-900">
                                        @if($renewalDate)
                                            Prochain prélèvement de <strong>{{ $nextAmount ?? $plan->price() }}</strong> le <strong>{{ $renewalDate }}</strong>
                                        @else
                                            Renouvellement automatique — <strong>{{ $plan->price() }}/mois</strong>
                                        @endif
                                    </p>
                                </div>
                                <span class="rp-body-text rp-body-text--sm font-semibold text-teal-900 bg-teal-100 px-3 py-1 rounded-full border border-teal-300 whitespace-nowrap">
                                    Auto-renouvelé
                                </span>
                            </div>
                        @endif

                        {{-- ── Past due update CTA ─────────────────────────── --}}
                        @if($isPastDue && $setupIntent)
                            <div class="px-6 py-4 border-t border-gray-100 bg-red-50 flex items-center justify-between gap-4 flex-wrap">
                                <p class="rp-body-text rp-body-text--sm text-red-900">{{ $isUnpaid ? 'Mettez à jour votre carte pour rétablir l\'accès.' : 'Mettez à jour votre carte pour garder l\'accès.' }}</p>
                                <button id="open-card-modal-pastdue" class="rp-btn rp-btn--brown" style="border-radius:10px;padding:10px 20px;background:#b91c1c;">
                                    <span class="rp-btn__main" style="font-size:10px;">Mettre à jour ma carte</span>
                                </button>
                            </div>
                        @endif

                        {{-- ── Action row ──────────────────────────────────── --}}
                        {{-- Manual: no cancel button, no subscribe CTA — they already have a subscription --}}
                        @if($isGrace || $isTrial || $isPastDue || ($isActive && !$isManual))
                            <div class="px-6 py-5 border-t border-gray-100 flex items-center justify-end gap-3">
                                @if($isGrace)
                                    <button id="open-resume-modal" class="rp-btn rp-btn--teal" style="border-radius:10px;padding:10px 24px;">
                                        <span class="rp-btn__main" style="font-size:10px;">Reprendre l'abonnement</span>
                                    </button>
                                @elseif($isTrial || $isActive || $isPastDue)
                                    <button id="open-cancel-modal" class="rp-btn rp-btn--outline" style="border-radius:10px;padding:10px 24px;">
                                        <span class="rp-btn__main" style="font-size:10px;">Résilier l'abonnement</span>
                                    </button>
                                @endif
                            </div>
                        @endif
                        {{-- Manual has no action row — payment card section below handles card addition --}}

                    @endif
                </div>

            @else
                {{-- ── NO SUBSCRIPTION CTA ─────────────────────────────── --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-5 fade-up delay-2">
                    <div class="px-8 py-12 flex flex-col items-center text-center">
                        <div class="w-16 h-16 rounded-2xl bg-teal-50 border border-teal-200 flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/>
                            </svg>
                        </div>
                        <h3 class="rp-heading mb-3" style="font-size:17px;">Aucun abonnement actif</h3>
                        <p class="rp-body-text mb-8 max-w-sm">
                            Accédez à l'ensemble des cours Référence Pilates en illimité, à votre rythme, depuis chez vous.
                        </p>
                        <div class="w-full max-w-xs bg-gray-50 border border-gray-200 rounded-2xl divide-y divide-gray-200 mb-8 text-left">
                            @foreach(['Accès illimité à tous les cours', 'Nouveaux contenus chaque semaine', 'Résiliable à tout moment'] as $feat)
                                <div class="flex items-center gap-3 px-5 py-3.5">
                                    <div class="shrink-0 w-7 h-7 rounded-lg bg-teal-50 flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <p class="rp-body-text rp-body-text--sm">{{ $feat }}</p>
                                </div>
                            @endforeach
                        </div>
                        @if($plan)
                            <p class="rp-body-text rp-body-text--sm mb-5">
                                À partir de <strong class="text-gray-900">{{ $plan->price() }}</strong> / mois
                            </p>
                        @endif
                        <a href="{{ route('checkout.index') }}" class="rp-btn rp-btn--teal rp-btn--full max-w-xs">
                            <span class="rp-btn__main">S'abonner maintenant</span>
                            <span class="rp-btn__sub">Accès illimité à tous les cours</span>
                        </a>
                        <a href="{{ route('dashboard.contacts.index') }}"
                           class="rp-body-text rp-body-text--sm mt-5 hover:text-gray-700 transition-colors">
                            Des questions ? Contactez-nous →
                        </a>
                    </div>
                </div>
            @endif

            {{-- ── PAYMENT METHOD CARD ──────────────────────────────────────
                 Shown for:
                 - Active / trial / grace subs (to update card)
                 - Manual subs (to ADD a card so they're ready when access ends)
                 Hidden only when subscription has fully ended (isEnded)
            ──────────────────────────────────────────────────────────────── --}}
            @if($subscription && !$isEnded)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-5 fade-up delay-3">
                    <div class="flex items-center gap-4 px-6 py-5 border-b border-gray-100">
                        <div class="shrink-0 w-11 h-11 rounded-xl bg-gray-900 flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h2 class="rp-heading" style="font-size:14px;letter-spacing:0.06em;">Moyen de paiement</h2>
                            <p class="rp-body-text rp-body-text--sm mt-0.5">
                                @if($isManual)
                                    Enregistrez votre carte pour faciliter le renouvellement futur.
                                @else
                                    Carte utilisée pour le renouvellement automatique.
                                @endif
                            </p>
                        </div>
                        @if($setupIntent)
                            <button id="open-card-modal" class="rp-btn rp-btn--outline" style="border-radius:10px;padding:8px 18px;">
                                <span class="rp-btn__main" style="font-size:10px;">
                                    {{ $paymentMethod ? 'Modifier' : 'Ajouter une carte' }}
                                </span>
                            </button>
                        @endif
                    </div>
                    <div class="px-6 py-6">
                        @if($paymentMethod)
                            @if($paymentMethod['expired'])
                                <div class="flex items-start gap-3 px-4 py-4 mb-5 rounded-xl bg-red-50 border border-red-200">
                                    <svg class="w-4 h-4 text-red-700 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="rp-body-text rp-body-text--sm text-red-900">Votre carte est <strong>expirée</strong>. Veuillez la mettre à jour immédiatement.</p>
                                </div>
                            @elseif($paymentMethod['expiring_soon'])
                                <div class="flex items-start gap-3 px-4 py-4 mb-5 rounded-xl bg-amber-50 border border-amber-200">
                                    <svg class="w-4 h-4 text-amber-700 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="rp-body-text rp-body-text--sm text-amber-900">Votre carte expire bientôt (<strong>{{ $paymentMethod['exp_month'] }}/{{ $paymentMethod['exp_year'] }}</strong>). Pensez à la mettre à jour.</p>
                                </div>
                            @endif
                            <div class="relative w-full max-w-sm rounded-2xl p-6 bg-gradient-to-br from-gray-700 to-gray-900 text-white shadow-xl select-none">
                                <div class="flex items-center justify-between mb-8">
                                    <p class="text-sm font-semibold tracking-widest uppercase text-white/80" style="font-family:var(--rp-body);">{{ $paymentMethod['brand'] }}</p>
                                    <div class="flex">
                                        <div class="w-7 h-7 rounded-full bg-red-500 opacity-85"></div>
                                        <div class="w-7 h-7 rounded-full bg-orange-400 opacity-85 -ml-3"></div>
                                    </div>
                                </div>
                                <p class="text-lg font-bold tracking-[0.35em] mb-6" style="font-family:var(--rp-body);">•••• •••• •••• {{ $paymentMethod['last4'] }}</p>
                                <div class="flex items-end justify-between">
                                    <div>
                                        <p class="text-xs text-white/50 uppercase tracking-widest mb-1" style="font-family:var(--rp-display);">Expire</p>
                                        <p class="text-sm font-semibold {{ $paymentMethod['expired'] ? 'text-red-300' : 'text-white' }}" style="font-family:var(--rp-body);">
                                            {{ $paymentMethod['exp_month'] }} / {{ $paymentMethod['exp_year'] }}
                                        </p>
                                    </div>
                                    <span class="text-xs font-semibold px-3 py-1.5 rounded-full" style="font-family:var(--rp-body);
                                        {{ $paymentMethod['expired'] ? 'background:rgba(239,68,68,0.25);color:#fca5a5;outline:1px solid rgba(239,68,68,0.4);' : ($paymentMethod['expiring_soon'] ? 'background:rgba(245,158,11,0.25);color:#fcd34d;outline:1px solid rgba(245,158,11,0.4);' : 'background:rgba(20,184,166,0.25);color:#5eead4;outline:1px solid rgba(20,184,166,0.4);') }}">
                                        {{ $paymentMethod['expired'] ? '✗ Expirée' : ($paymentMethod['expiring_soon'] ? '⚠ Expire bientôt' : '✓ Active') }}
                                    </span>
                                </div>
                            </div>
                        @else
                            {{-- No card on file --}}
                            @if($isManual && $setupIntent)
                                {{-- Manual sub with no card: prompt to add one --}}
                                <div class="flex items-start gap-4 p-5 rounded-2xl bg-blue-50 border border-blue-200 mb-5">
                                    <div class="shrink-0 w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center mt-0.5">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="rp-body-text rp-body-text--sm font-semibold text-blue-900 mb-1">Aucune carte enregistrée</p>
                                        <p class="rp-body-text rp-body-text--sm text-blue-700">
                                            Votre accès actuel est offert gratuitement.
                                            Enregistrez votre carte maintenant pour pouvoir continuer à accéder aux cours lorsque cet accès prendra fin, sans aucune interruption.
                                        </p>
                                    </div>
                                </div>
                                <button id="open-card-modal-manual" class="rp-btn rp-btn--teal" style="border-radius:10px;padding:10px 24px;">
                                    <span class="rp-btn__main" style="font-size:10px;">Enregistrer ma carte bancaire</span>
                                    <span class="rp-btn__sub" style="font-size:9px;">Aucun prélèvement immédiat — vérification sécurisée uniquement</span>
                                </button>
                            @else
                                <div class="flex items-center gap-4 py-4">
                                    <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    </div>
                                    <p class="rp-body-text rp-body-text--sm">Aucun moyen de paiement enregistré.</p>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endif

            {{-- ── Help ─────────────────────────────────────────────────── --}}
            <div class="flex items-center gap-5 p-6 bg-white border border-gray-200 rounded-2xl shadow-sm fade-up delay-4">
                <div class="shrink-0 w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="rp-heading" style="font-size:14px;letter-spacing:0.06em;">Besoin d'aide ?</p>
                    <p class="rp-body-text rp-body-text--sm mt-0.5">Pour toute question sur votre abonnement ou votre facturation, notre équipe est disponible.</p>
                </div>
                <a href="{{ route('dashboard.contacts.index') }}" class="rp-btn rp-btn--outline shrink-0" style="border-radius:10px;padding:10px 20px;">
                    <span class="rp-btn__main" style="font-size:10px;">Nous contacter</span>
                </a>
            </div>

        </div>
    </div>

    {{-- ── UPDATE / ADD CARD MODAL ──────────────────────────────────────── --}}
    @if($setupIntent)
        <div id="card-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
            <div id="card-modal-backdrop" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
            <div class="modal-panel relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
                <div class="flex items-center gap-4 px-6 py-5 border-b border-gray-100">
                    <div class="shrink-0 w-10 h-10 rounded-xl bg-gray-900 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="rp-heading" style="font-size:13px;letter-spacing:0.06em;">
                            {{ $paymentMethod ? 'Mettre à jour la carte' : 'Enregistrer une carte bancaire' }}
                        </h3>
                        <p class="rp-body-text rp-body-text--sm mt-0.5">
                            @if($isManual && !$paymentMethod)
                                Aucun prélèvement immédiat. Votre carte est enregistrée en toute sécurité pour un usage futur.
                            @else
                                Votre nouvelle carte sera utilisée pour les prochains prélèvements.
                            @endif
                        </p>
                    </div>
                    <button id="close-card-modal" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="px-6 py-6">
                    <div id="update-card-errors" class="hidden mb-4 flex items-center gap-3 text-sm bg-red-50 border border-red-200 px-4 py-3 rounded-xl">
                        <svg class="w-4 h-4 text-red-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span id="update-card-errors-text" class="rp-body-text rp-body-text--sm text-red-900"></span>
                    </div>
                    <form id="update-card-form" method="POST" action="{{ route('dashboard.billing.update', 1) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="payment_method" id="update-payment-method-input"/>
                        <div class="mb-5">
                            <label class="block mb-2" style="font-family:var(--rp-display);font-size:9px;letter-spacing:0.22em;text-transform:uppercase;color:#7a6558;">Nom sur la carte</label>
                            <input id="update-card-holder" type="text" placeholder="Jean Dupont" value="{{ auth()->user()->name }}"
                                   class="block w-full py-3 px-4 border border-gray-200 rounded-xl text-gray-800 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400 transition-colors"
                                   style="font-family:var(--rp-body);"/>
                        </div>
                        <div class="mb-4">
                            <label class="block mb-2" style="font-family:var(--rp-display);font-size:9px;letter-spacing:0.22em;text-transform:uppercase;color:#7a6558;">Numéro de carte</label>
                            <div id="update-card-element" class="w-full py-3.5 px-4 border border-gray-200 rounded-xl bg-white focus-within:ring-2 focus-within:ring-teal-400 transition-all"></div>
                        </div>
                        <div class="mb-7" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                            <div>
                                <label class="block mb-2" style="font-family:var(--rp-display);font-size:9px;letter-spacing:0.22em;text-transform:uppercase;color:#7a6558;">Date d'expiration</label>
                                <div id="update-card-expiry" class="w-full py-3.5 px-4 border border-gray-200 rounded-xl bg-white focus-within:ring-2 focus-within:ring-teal-400 transition-all"></div>
                            </div>
                            <div>
                                <label class="block mb-2" style="font-family:var(--rp-display);font-size:9px;letter-spacing:0.22em;text-transform:uppercase;color:#7a6558;">Cryptogramme (CVC)</label>
                                <div id="update-card-cvc" class="w-full py-3.5 px-4 border border-gray-200 rounded-xl bg-white focus-within:ring-2 focus-within:ring-teal-400 transition-all"></div>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <button type="submit" id="update-card-btn" class="rp-btn rp-btn--teal rp-btn--full">
                                <span class="rp-btn__main">
                                    {{ $paymentMethod ? 'Enregistrer la nouvelle carte' : 'Enregistrer ma carte' }}
                                </span>
                            </button>
                            <button type="button" id="close-card-modal-2" class="rp-btn rp-btn--outline rp-btn--full">
                                <span class="rp-btn__main">Annuler</span>
                            </button>
                        </div>
                        <p class="rp-body-text rp-body-text--sm text-center mt-4">🔒 Paiement 100 % sécurisé via Stripe</p>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- ── CANCEL MODAL ─────────────────────────────────────────────── --}}
    @if($subscription && ($isTrial || $isActive || $isPastDue) && !$isManual)
        <div id="cancel-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
            <div id="cancel-modal-backdrop" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
            <div class="modal-panel relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
                <div class="flex items-center gap-2 px-6 pt-6 pb-0">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full bg-gray-900 flex items-center justify-center text-white font-semibold" style="font-family:var(--rp-display);font-size:10px;" id="step-1-dot">1</div>
                        <span class="rp-body-text rp-body-text--sm font-semibold text-gray-800" id="step-1-label">Confirmation</span>
                    </div>
                    <div class="flex-1 h-px bg-gray-200 mx-2"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-semibold" style="font-family:var(--rp-display);font-size:10px;" id="step-2-dot">2</div>
                        <span class="rp-body-text rp-body-text--sm font-semibold text-gray-400" id="step-2-label">Résiliation</span>
                    </div>
                </div>
                <div id="modal-step-1" class="px-6 pt-7 pb-7">
                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="rp-heading text-center mb-3" style="font-size:16px;">Voulez-vous vraiment résilier ?</h3>
                    <p class="rp-body-text rp-body-text--sm text-center mb-2">
                        Vous perdrez l'accès à tous les cours Référence Pilates
                        @if($isPastDue) dès maintenant.
                        @elseif($renewalDate) le <strong>{{ $renewalDate }}</strong>.
                        @else à la fin de votre période en cours.
                        @endif
                    </p>
                    <p class="rp-body-text rp-body-text--sm text-center mb-7 text-gray-400">
                        @if($isPastDue) Votre dernier paiement n'est pas passé : la résiliation prend effet tout de suite et aucun nouveau prélèvement ne sera tenté.
                        @elseif($isTrial) Vous gardez l'accès jusqu'à la fin de votre essai et ne serez pas prélevé.
                        @else Votre abonnement restera actif jusqu'à la fin de la période déjà payée.
                        @endif
                    </p>
                    <div class="space-y-3">
                        <button id="close-cancel-modal" class="rp-btn rp-btn--teal rp-btn--full">
                            <span class="rp-btn__main">Conserver mon abonnement</span>
                        </button>
                        <button id="go-to-step-2" class="rp-btn rp-btn--outline rp-btn--full">
                            <span class="rp-btn__main">Continuer vers la résiliation →</span>
                        </button>
                    </div>
                </div>
                <div id="modal-step-2" class="hidden px-6 pt-7 pb-7">
                    <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="rp-heading text-center mb-3" style="font-size:16px;">Dernière confirmation</h3>
                    <p class="rp-body-text rp-body-text--sm text-center mb-7">
                        En confirmant, votre abonnement sera résilié et <strong>ne sera pas renouvelé</strong>. Aucun remboursement ne sera effectué pour la période en cours.
                    </p>
                    <div class="space-y-3">
                        <button id="close-cancel-modal-2" class="rp-btn rp-btn--teal rp-btn--full">
                            <span class="rp-btn__main">Non, conserver mon abonnement</span>
                        </button>
                        <form id="cancel-form" action="{{ route('dashboard.cancel', $subscription->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" id="cancel-submit-btn" class="rp-btn rp-btn--outline rp-btn--full" style="border-color:#fca5a5;color:#b91c1c;">
                                <span class="rp-btn__main">Oui, résilier définitivement</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ── RESUME MODAL ─────────────────────────────────────────────── --}}
    @if($subscription && $isGrace)
        <div id="resume-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
            <div id="resume-modal-backdrop" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
            <div class="modal-panel relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
                <div class="px-6 pt-8 pb-0 flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-2xl bg-teal-50 flex items-center justify-center mb-5">
                        <svg class="w-8 h-8 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
                        </svg>
                    </div>
                    <h3 class="rp-heading mb-3" style="font-size:16px;">Reprendre votre abonnement</h3>
                    <p class="rp-body-text rp-body-text--sm mb-2">
                        Votre abonnement sera immédiatement réactivé et se renouvellera automatiquement.
                    </p>
                    @if($subscription->ends_at)
                        <p class="rp-body-text rp-body-text--sm font-semibold text-teal-800 bg-teal-50 border border-teal-200 px-4 py-2 rounded-full mt-2 mb-2">
                            Accès garanti jusqu'au {{ $subscription->ends_at->format('d/m/Y') }} et au-delà
                        </p>
                    @endif
                </div>
                <div class="mx-6 my-6 bg-gray-50 border border-gray-200 rounded-xl divide-y divide-gray-100">
                    <div class="flex items-center justify-between px-5 py-3.5">
                        <span class="rp-label" style="font-size:9px;">Plan</span>
                        <span class="rp-body-text rp-body-text--sm font-semibold text-gray-900">{{ $plan->name }}</span>
                    </div>
                    <div class="flex items-center justify-between px-5 py-3.5">
                        <span class="rp-label" style="font-size:9px;">Montant</span>
                        <span class="rp-body-text rp-body-text--sm font-semibold text-gray-900">{{ $plan->price() }} / mois</span>
                    </div>
                    @if($subscription->ends_at)
                        <div class="flex items-center justify-between px-5 py-3.5">
                            <span class="rp-label" style="font-size:9px;">Prochain renouvellement</span>
                            <span class="rp-body-text rp-body-text--sm font-semibold text-teal-700">{{ $subscription->ends_at->format('d/m/Y') }}</span>
                        </div>
                    @endif
                </div>
                <div class="px-6 pb-7 space-y-3">
                    <form id="resume-form" action="{{ route('dashboard.resume', $subscription->id) }}" method="POST">
                        @csrf @method('PUT')
                        <button type="submit" id="resume-submit-btn" class="rp-btn rp-btn--teal rp-btn--full">
                            <span class="rp-btn__main">Oui, reprendre mon abonnement</span>
                        </button>
                    </form>
                    <button id="close-resume-modal" class="rp-btn rp-btn--outline rp-btn--full">
                        <span class="rp-btn__main">Annuler</span>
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

                // First, so that cancelling still works when Stripe's script is blocked or fails.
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

                $('open-resume-modal')?.addEventListener('click',     () => openModal('resume-modal'));
                $('close-resume-modal')?.addEventListener('click',    () => closeModal('resume-modal'));
                $('resume-modal-backdrop')?.addEventListener('click', () => closeModal('resume-modal'));

                $('resume-form')?.addEventListener('submit', e => {
                    const btn = $('resume-submit-btn');
                    if (btn?.disabled) { e.preventDefault(); return; }
                    lockBtn(btn, 'Réactivation en cours…', 'spinner spinner-teal');
                });

                @if($setupIntent)
                const stripe   = Stripe('{{ config("cashier.key") }}');
                const elements = stripe.elements({
                    locale: 'fr',
                    fonts: [{ cssSrc: 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&display=swap' }],
                });
                let cardEl = null, cardMounted = false;

                const errBox = $('update-card-errors');
                const errTxt = $('update-card-errors-text');

                function showErr(msg) { errTxt.textContent = msg; errBox.classList.remove('hidden'); }
                function hideErr()    { errBox.classList.add('hidden'); }

                function mountCard() {
                    if (cardMounted) return;
                    const cardStyle = {
                        base: {
                            iconColor: '#3d7b74',
                            color: '#322218',
                            fontFamily: 'Manrope, system-ui, sans-serif',
                            fontWeight: '400',
                            fontSize: '15px',
                            '::placeholder': { color: '#b5a597' },
                        },
                        invalid: { iconColor: '#dc2626', color: '#dc2626' },
                    };
                    // Three separate fields: card number, expiry (MM / AA) and CVC.
                    cardEl = elements.create('cardNumber', { style: cardStyle, showIcon: true, disableLink: true, placeholder: '1234 1234 1234 1234' });
                    const expiryEl = elements.create('cardExpiry', { style: cardStyle, placeholder: 'MM / AA' });
                    const cvcEl    = elements.create('cardCvc',    { style: cardStyle, placeholder: 'CVC' });
                    cardEl.mount('#update-card-element');
                    expiryEl.mount('#update-card-expiry');
                    cvcEl.mount('#update-card-cvc');
                    cardMounted = true;
                    const fieldErrors = {};
                    [['number', cardEl], ['expiry', expiryEl], ['cvc', cvcEl]].forEach(([name, field]) => {
                        field.addEventListener('change', e => {
                            fieldErrors[name] = e.error ? e.error.message : null;
                            const first = Object.values(fieldErrors).find(Boolean);
                            first ? showErr(first) : hideErr();
                        });
                    });
                }

                function openCardModal() { openModal('card-modal'); setTimeout(mountCard, 60); }

                // All three triggers open the same modal
                $('open-card-modal')?.addEventListener('click', openCardModal);
                $('open-card-modal-pastdue')?.addEventListener('click', openCardModal);
                $('open-card-modal-manual')?.addEventListener('click', openCardModal);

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
                    if (!cardEl)              { showErr("Le formulaire de carte n'est pas initialisé. Veuillez réessayer."); return; }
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

            });
        </script>
    @endpush

</x-layouts.client>
