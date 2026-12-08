<x-guest-layout>
    <section class="relative w-full min-h-screen bg-cover bg-center flex items-center justify-center py-24"
             style="background-image: url({{ asset('guest/img/sec2-1.jpg') }});">

        <div class="absolute inset-0 bg-black bg-opacity-80"></div>

        <div class="relative z-10 w-full max-w-6xl mx-auto px-4 py-12">

            @php
                $user = auth()->user();
                $plan = $plans->first();

                // Load all subs to detect manual ones (not visible via Cashier subscribed())
                $allSubs      = $user->subs ?? collect();
                $now          = \Carbon\Carbon::now();

                // Check for active manual subscription
                $manualSub = $allSubs->first(function ($sub) use ($now) {
                    if ($sub->stripe_status !== 'manual') return false;
                    if (is_null($sub->ends_at)) return true;
                    return $now->lte(\Carbon\Carbon::parse($sub->ends_at)->endOfDay());
                });

                $isSubscribed   = $plan && $user->subscribed($plan->stripe_name);
                $subscription   = $isSubscribed ? $user->subscription($plan->stripe_name) : null;

                $onTrial        = $subscription?->onTrial()       ?? false;
                $onGrace        = $subscription?->onGracePeriod() ?? false;
                $isEnded        = $subscription?->ended()         ?? false;
                $isPastDue      = $subscription?->stripe_status === 'past_due';
                $isIncomplete   = in_array($subscription?->stripe_status, ['incomplete', 'incomplete_expired']);
                $isActive       = $isSubscribed && !$onTrial && !$onGrace && !$isEnded && !$isPastDue && !$isIncomplete;

                // Show form only if: never subscribed (and no manual), or subscription fully ended
                $hasActiveAccess = $isActive || $onTrial || $onGrace || $manualSub;
                $canSubscribe    = !$hasActiveAccess && (!$isSubscribed || $isEnded || $isIncomplete);
            @endphp

            {{-- ══════════════════════════════════════════════════
                 FORM — user can subscribe
            ══════════════════════════════════════════════════ --}}
            @if($canSubscribe)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">

                    {{-- Left: benefits --}}
                    <div class="text-white space-y-8">
                        <div>
                            <p class="rp-label rp-label--white mb-3">Référence Pilates</p>
                            <h1 class="text-4xl xl:text-5xl font-bold leading-tight">
                                Commencez votre<br>
                                <em class="rp-em rp-em--teal not-italic">pratique aujourd'hui</em>
                            </h1>
                            <p class="mt-4 text-white/70 text-base leading-relaxed">
                                Accès illimité à toute notre bibliothèque de cours Pilates, pour tous les niveaux.
                            </p>
                        </div>

                        @php
                            $benefits = [
                                ['icon' => 'gift-outline',             'text' => "14 jours d'essai gratuit"],
                                ['icon' => 'play-circle-outline',      'text' => 'Accès illimité à toutes les vidéos'],
                                ['icon' => 'layers-outline',           'text' => 'Sur tapis, avec ou sans matériel, tous niveaux'],
                                ['icon' => 'calendar-outline',         'text' => 'Nouvelles vidéos ajoutées chaque mois'],
                                ['icon' => 'close-circle-outline',     'text' => 'Annulation facile en ligne à tout moment'],
                                ['icon' => 'refresh-outline',          'text' => 'Renouvellement automatique sans surprise'],
                                ['icon' => 'shield-checkmark-outline', 'text' => 'Paiement 100% sécurisé via Stripe'],
                            ];
                        @endphp

                        <ul class="space-y-3">
                            @foreach($benefits as $b)
                                <li class="flex items-center gap-3">
                                    <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-500/20 border border-teal-400/30
                                                 flex items-center justify-center">
                                        <ion-icon name="{{ $b['icon'] }}" class="text-teal-400 text-base"></ion-icon>
                                    </span>
                                    <span class="text-sm font-medium text-white/90">{{ $b['text'] }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="flex items-center gap-4 pt-2 flex-wrap">
                            <div class="flex items-center gap-2 px-3 py-2 bg-white/10 rounded-xl border border-white/10">
                                <ion-icon name="lock-closed-outline" class="text-teal-400 text-sm"></ion-icon>
                                <span class="text-xs text-white/70 font-medium">SSL sécurisé</span>
                            </div>
                            <div class="flex items-center gap-2 px-3 py-2 bg-white/10 rounded-xl border border-white/10">
                                <ion-icon name="card-outline" class="text-teal-400 text-sm"></ion-icon>
                                <span class="text-xs text-white/70 font-medium">Stripe Payments</span>
                            </div>
                            <div class="flex items-center gap-2 px-3 py-2 bg-white/10 rounded-xl border border-white/10">
                                <ion-icon name="shield-checkmark-outline" class="text-teal-400 text-sm"></ion-icon>
                                <span class="text-xs text-white/70 font-medium">Sans engagement</span>
                            </div>
                        </div>
                    </div>

                    {{-- Right: Payment card --}}
                    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden"
                         x-data="{ selectedPlan: '{{ $firstPlan->id }}' }">

                        <div class="px-8 pt-8 pb-5 border-b border-dashed border-gray-200 text-center">
                            <p class="rp-label rp-label--center mb-2">Abonnement</p>
                            <h2 class="text-2xl font-bold text-gray-900">Choisissez votre formule</h2>
                            <p class="text-sm text-gray-500 mt-1">14 jours gratuits · Sans engagement · Résiliable à tout moment</p>
                        </div>

                        <div class="px-8 py-7 space-y-6">

                            {{-- Plan selector --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">
                                    Type d'abonnement
                                </label>
                                <div class="space-y-2">
                                    @foreach($plans as $p)
                                        <label class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition-all duration-150"
                                               :class="selectedPlan === '{{ $p->id }}' ? 'border-teal-500 bg-teal-50' : 'border-gray-200 hover:border-gray-300'"
                                               @click="selectedPlan = '{{ $p->id }}'">
                                            <span class="shrink-0 w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors duration-150"
                                                  :class="selectedPlan === '{{ $p->id }}' ? 'border-teal-500 bg-teal-500' : 'border-gray-300'">
                                                <span x-show="selectedPlan === '{{ $p->id }}'" class="w-2 h-2 rounded-full bg-white"></span>
                                            </span>
                                            <div class="flex-1">
                                                <p class="text-sm font-bold text-gray-800">{{ $p->name }}</p>
                                                <p class="text-xs text-gray-500 mt-0.5">Accès complet à tous les cours</p>
                                            </div>
                                            <span class="text-base font-bold text-teal-700">{{ $p->price() }}</span>
                                            <input type="radio" name="plan" value="{{ $p->id }}"
                                                   class="sr-only" {{ $loop->first ? 'checked' : '' }}>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error for="plans" class="mt-2"/>
                            </div>

                            <div class="rp-divider">Paiement sécurisé</div>

                            {{-- Payment method --}}
                            <div class="flex items-center gap-3 p-4 rounded-xl border-2 border-teal-500 bg-teal-50">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('assets/admin/img/logos/visa.png') }}" class="h-6 w-auto" alt="Visa">
                                    <img src="{{ asset('assets/admin/img/logos/mastercard.png') }}" class="h-6 w-auto" alt="Mastercard">
                                </div>
                                <span class="text-sm font-bold text-gray-700">Carte bancaire (CB)</span>
                                <span class="ml-auto flex items-center gap-1 text-xs text-teal-700 font-semibold">
                                    <ion-icon name="lock-closed-outline" class="text-sm"></ion-icon>
                                    Sécurisé
                                </span>
                            </div>

                            {{-- Stripe form --}}
                            <form method="POST" action="{{ route('checkout.store') }}" id="payment-form">
                                @csrf

                                <x-validation-errors class="mb-4"/>

                                <div id="card-errors"
                                     class="hidden mb-4 items-center gap-2 text-sm font-semibold text-red-600
                                            bg-red-50 border border-red-100 px-4 py-3 rounded-xl">
                                    <ion-icon name="alert-circle-outline" class="text-base shrink-0"></ion-icon>
                                    <span id="card-errors-text"></span>
                                </div>

                                <div class="mb-4">
                                    <label for="card-holder-name"
                                           class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                                        Nom sur la carte
                                    </label>
                                    <input id="card-holder-name" type="text" placeholder="Jean Dupont"
                                           required autocomplete="cc-name"
                                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                                  text-gray-700 placeholder-gray-400 focus:outline-none
                                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                                  transition-colors duration-150"/>
                                </div>

                                <div class="mb-4">
                                    <label for="card-element" class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                                        Numéro de carte
                                    </label>
                                    <div id="card-element"
                                         class="w-full py-3.5 px-4 border border-gray-200 rounded-xl
                                                focus-within:ring-2 focus-within:ring-teal-400
                                                focus-within:border-transparent transition-all duration-150 bg-white">
                                    </div>
                                </div>

                                <div class="mb-6" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                                    <div>
                                        <label for="card-expiry" class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                                            Date d'expiration
                                        </label>
                                        <div id="card-expiry"
                                             class="w-full py-3.5 px-4 border border-gray-200 rounded-xl
                                                focus-within:ring-2 focus-within:ring-teal-400
                                                focus-within:border-transparent transition-all duration-150 bg-white">
                                        </div>
                                    </div>
                                    <div>
                                        <label for="card-cvc" class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                                            Cryptogramme (CVC)
                                        </label>
                                        <div id="card-cvc"
                                             class="w-full py-3.5 px-4 border border-gray-200 rounded-xl
                                                focus-within:ring-2 focus-within:ring-teal-400
                                                focus-within:border-transparent transition-all duration-150 bg-white">
                                        </div>
                                    </div>
                                </div>

                                {{-- Coupon --}}
                                <div x-data="couponForm()" class="mb-6">
                                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                                        Code promo
                                        <span class="normal-case tracking-normal font-medium text-gray-400 ml-1">(optionnel)</span>
                                    </label>
                                    <div class="flex gap-2">
                                        <div class="relative flex-1">
                                            <input type="text"
                                                   x-model="code"
                                                   @input="reset()"
                                                   placeholder="EX: PILATES14"
                                                   :disabled="applied"
                                                   :class="{
                                                       'border-teal-400 bg-teal-50 text-teal-700 font-bold': applied,
                                                       'border-red-400 bg-red-50 text-red-700': error,
                                                       'border-gray-200': !applied && !error
                                                   }"
                                                   class="block w-full text-sm py-3 pl-4 pr-10 border rounded-xl
                                                          placeholder-gray-400 focus:outline-none focus:ring-2
                                                          focus:ring-teal-400 focus:border-transparent
                                                          transition-all duration-150 uppercase tracking-widest
                                                          disabled:cursor-not-allowed"/>
                                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                                <template x-if="applied">
                                                    <ion-icon name="checkmark-circle" class="text-teal-500 text-lg"></ion-icon>
                                                </template>
                                                <template x-if="error && !applied">
                                                    <ion-icon name="close-circle" class="text-red-400 text-lg"></ion-icon>
                                                </template>
                                            </div>
                                        </div>
                                        <button type="button"
                                                @click="applied ? removeCoupon() : validateCoupon()"
                                                :disabled="loading || (!applied && code.trim() === '')"
                                                :class="applied
                                                    ? 'bg-red-50 text-red-500 border border-red-100 hover:bg-red-100'
                                                    : 'bg-teal-600 text-white hover:bg-teal-700 disabled:opacity-40 disabled:cursor-not-allowed'"
                                                class="shrink-0 px-4 py-3 rounded-xl text-xs font-bold transition-all
                                                       duration-150 flex items-center gap-1.5 min-w-[100px] justify-center">
                                            <template x-if="loading">
                                                <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                                                </svg>
                                            </template>
                                            <template x-if="!loading">
                                                <ion-icon :name="applied ? 'trash-outline' : 'pricetag-outline'" class="text-sm"></ion-icon>
                                            </template>
                                            <span x-text="loading ? '' : (applied ? 'Retirer' : 'Appliquer')"></span>
                                        </button>
                                    </div>
                                    <div x-show="applied"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 -translate-y-1"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         style="display:none"
                                         class="mt-2.5 flex items-center justify-between px-4 py-2.5
                                                bg-teal-50 border border-teal-200 rounded-xl">
                                        <div class="flex items-center gap-2">
                                            <ion-icon name="pricetag-outline" class="text-teal-600 text-sm shrink-0"></ion-icon>
                                            <span class="text-xs font-bold text-teal-700" x-text="successMessage"></span>
                                        </div>
                                        <span class="text-sm font-bold text-teal-700" x-text="discountLabel"></span>
                                    </div>
                                    <div x-show="error"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 -translate-y-1"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         style="display:none"
                                         class="mt-2.5 flex items-center gap-2 px-4 py-2.5
                                                bg-red-50 border border-red-100 rounded-xl">
                                        <ion-icon name="alert-circle-outline" class="text-red-400 text-sm shrink-0"></ion-icon>
                                        <span class="text-xs font-semibold text-red-500" x-text="error"></span>
                                    </div>
                                    <input type="hidden" name="coupon" :value="applied ? code.trim().toUpperCase() : ''"/>
                                </div>

                                <button type="submit" id="card-button"
                                        data-secret="{{ $intent->client_secret }}"
                                        class="rp-btn rp-btn--teal rp-btn--full w-full">
                                    <span id="btn-default">
                                        <span class="rp-btn__main">
                                            Démarrer mon essai gratuit — <span id="price">{{ $firstPlan->price() }}</span>
                                        </span>
                                        <span class="rp-btn__sub">14 jours gratuits · Sans engagement</span>
                                    </span>
                                    <span id="btn-loading" style="display:none"
                                          class="flex items-center justify-center gap-2 py-1">
                                        <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                                        </svg>
                                        <span class="text-sm font-semibold text-white">Traitement en cours…</span>
                                    </span>
                                </button>
                            </form>

                            <p class="text-xs text-center text-gray-400 leading-relaxed">
                                En continuant, vous acceptez nos
                                <a href="{{ route('terms.show') }}" class="underline text-gray-500 hover:text-teal-600 transition-colors">conditions d'utilisation</a>
                                et notre
                                <a href="{{ route('privacy') }}" class="underline text-gray-500 hover:text-teal-600 transition-colors">politique de confidentialité</a>.
                                Votre abonnement se renouvelle automatiquement. Résiliable à tout moment.
                            </p>

                        </div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════════
                     STATUS CARDS — user already has a subscription
                ══════════════════════════════════════════════════ --}}
            @else
                <div class="max-w-2xl mx-auto space-y-6">

                    {{-- ── MANUAL (admin-created) ── --}}
                    @if($manualSub)
                        @php
                            $manualEndsAt   = $manualSub->ends_at ? \Carbon\Carbon::parse($manualSub->ends_at) : null;
                            $manualDaysLeft = $manualEndsAt ? max(0, (int) $now->diffInDays($manualEndsAt, false)) : null;
                        @endphp
                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                            <div class="px-8 pt-8 pb-5 border-b border-dashed border-purple-100 bg-purple-50">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center">
                                        <ion-icon name="time-outline" class="text-purple-600 text-xl"></ion-icon>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-purple-600">Accès offert</p>
                                        <h2 class="text-xl font-bold text-gray-900">{{ $plan->name }}</h2>
                                    </div>
                                    <span class="ml-auto text-xs font-bold text-purple-700 bg-purple-100
                                                 border border-purple-200 px-3 py-1.5 rounded-full">
                                        Offert ✓
                                    </span>
                                </div>
                                @if($manualEndsAt)
                                    <p class="text-sm text-purple-700 bg-purple-100 border border-purple-200 rounded-xl px-4 py-3 font-medium">
                                        Votre accès offert est valable jusqu'au
                                        <strong>{{ $manualEndsAt->format('d/m/Y') }}</strong>
                                        @if($manualDaysLeft !== null)
                                            — encore <strong>{{ $manualDaysLeft }} jour(s)</strong>.
                                        @endif
                                        Pour continuer après cette date, souscrivez un abonnement.
                                    </p>
                                @else
                                    <p class="text-sm text-purple-700 bg-purple-100 border border-purple-200 rounded-xl px-4 py-3 font-medium">
                                        Votre accès est actif sans date de fin définie. Profitez-en !
                                    </p>
                                @endif
                            </div>
                            <div class="px-8 py-6 flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('dashboard.courses.index') }}" class="rp-btn rp-btn--teal flex-1">
                                    <span class="rp-btn__main">Accéder à mes cours</span>
                                    <span class="rp-btn__sub">Profiter de mon accès offert</span>
                                </a>
                                @if($manualEndsAt)
                                    {{-- Show subscribe CTA so they can set up payment before access ends --}}
                                    <a href="{{ route('dashboard.billing.index') }}"
                                       class="flex-1 flex items-center justify-center gap-2 px-6 py-3 rounded-xl
                                              border border-gray-200 text-sm font-semibold text-gray-600
                                              hover:bg-gray-50 transition-colors duration-150">
                                        <ion-icon name="card-outline" class="text-base"></ion-icon>
                                        Préparer mon abonnement
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- ── PAST DUE ── --}}
                    @elseif($isPastDue)
                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                            <div class="px-8 pt-8 pb-5 border-b border-dashed border-orange-100 bg-orange-50">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center">
                                        <ion-icon name="warning-outline" class="text-orange-600 text-xl"></ion-icon>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-orange-600">Paiement en échec</p>
                                        <h2 class="text-xl font-bold text-gray-900">{{ $plan->name }}</h2>
                                    </div>
                                </div>
                                <p class="text-sm text-orange-700 bg-orange-100 border border-orange-200 rounded-xl px-4 py-3 font-medium">
                                    Votre dernier paiement a échoué. Veuillez mettre à jour votre moyen de paiement pour conserver votre accès.
                                </p>
                            </div>
                            <div class="px-8 py-6 flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('profile.show') }}" class="rp-btn rp-btn--teal flex-1">
                                    <span class="rp-btn__main">Mettre à jour mon paiement</span>
                                    <span class="rp-btn__sub">Éviter la suspension de votre accès</span>
                                </a>
                                <a href="{{ route('dashboard.courses.index') }}"
                                   class="flex-1 flex items-center justify-center gap-2 px-6 py-3 rounded-xl
                                          border border-gray-200 text-sm font-semibold text-gray-600
                                          hover:bg-gray-50 transition-colors duration-150">
                                    <ion-icon name="play-circle-outline" class="text-base"></ion-icon>
                                    Mes cours
                                </a>
                            </div>
                        </div>

                        {{-- ── GRACE PERIOD ── --}}
                    @elseif($onGrace)
                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                            <div class="px-8 pt-8 pb-5 border-b border-dashed border-amber-100 bg-amber-50">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                                        <ion-icon name="time-outline" class="text-amber-600 text-xl"></ion-icon>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">Période de grâce</p>
                                        <h2 class="text-xl font-bold text-gray-900">{{ $plan->name }}</h2>
                                    </div>
                                </div>
                                <p class="text-sm text-amber-700 bg-amber-100 border border-amber-200 rounded-xl px-4 py-3 font-medium">
                                    Votre abonnement a été résilié. Vous conservez l'accès jusqu'au
                                    <strong>{{ $subscription->ends_at->format('d/m/Y') }}</strong>.
                                    Reprenez avant cette date pour ne pas perdre votre accès.
                                </p>
                            </div>
                            <div class="px-8 py-6 flex flex-col sm:flex-row gap-3">
                                <form action="{{ route('dashboard.resume', $subscription->id) }}"
                                      method="POST" class="flex-1"
                                      onsubmit="return confirm('Confirmer la reprise de votre abonnement ?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="rp-btn rp-btn--teal rp-btn--full w-full">
                                        <span class="rp-btn__main">Reprendre mon abonnement</span>
                                        <span class="rp-btn__sub">{{ $plan->name }} · {{ $plan->price() }}</span>
                                    </button>
                                </form>
                                <a href="{{ route('dashboard.courses.index') }}"
                                   class="flex-1 flex items-center justify-center gap-2 px-6 py-3 rounded-xl
                                          border border-gray-200 text-sm font-semibold text-gray-600
                                          hover:bg-gray-50 transition-colors duration-150">
                                    <ion-icon name="play-circle-outline" class="text-base"></ion-icon>
                                    Mes cours
                                </a>
                            </div>
                        </div>

                        {{-- ── TRIAL ── --}}
                    @elseif($onTrial)
                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                            <div class="px-8 pt-8 pb-5 border-b border-dashed border-blue-100 bg-blue-50">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                                        <ion-icon name="hourglass-outline" class="text-blue-600 text-xl"></ion-icon>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-blue-600">Période d'essai</p>
                                        <h2 class="text-xl font-bold text-gray-900">{{ $plan->name }}</h2>
                                    </div>
                                </div>
                                <p class="text-sm text-blue-700 bg-blue-100 border border-blue-200 rounded-xl px-4 py-3 font-medium">
                                    Votre période d'essai se termine le
                                    <strong>{{ $subscription->trial_ends_at->format('d/m/Y') }}</strong>.
                                    Votre abonnement sera automatiquement activé ensuite.
                                </p>
                            </div>
                            <div class="px-8 py-6 flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('dashboard.courses.index') }}" class="rp-btn rp-btn--teal flex-1">
                                    <span class="rp-btn__main">Accéder à mes cours</span>
                                    <span class="rp-btn__sub">Profiter de mon essai gratuit</span>
                                </a>
                                <form action="{{ route('dashboard.cancel', $subscription->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir annuler votre essai ? Vous perdrez immédiatement l\'accès.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full sm:w-auto flex items-center justify-center gap-1.5 px-5 py-3
                                                   rounded-xl border border-red-100 text-sm font-semibold
                                                   text-red-500 hover:bg-red-50 transition-colors duration-150">
                                        <ion-icon name="close-circle-outline" class="text-base"></ion-icon>
                                        Annuler l'essai
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- ── ACTIVE ── --}}
                    @elseif($isActive)
                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                            <div class="px-8 pt-8 pb-5 border-b border-dashed border-teal-100 bg-teal-50">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="w-10 h-10 rounded-xl bg-teal-500 flex items-center justify-center shadow-sm shadow-teal-200">
                                        <ion-icon name="checkmark-circle-outline" class="text-white text-xl"></ion-icon>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-teal-600">Abonnement actif</p>
                                        <h2 class="text-xl font-bold text-gray-900">{{ $plan->name }}</h2>
                                    </div>
                                    <span class="ml-auto text-xs font-bold text-teal-700 bg-teal-100
                                                 border border-teal-200 px-3 py-1.5 rounded-full">
                                        Actif ✓
                                    </span>
                                </div>
                                <div class="mt-6">
                                    @if($subscription->ends_at)
                                        <p class="text-sm text-teal-700 bg-teal-100 border border-teal-200 rounded-xl px-4 py-3 font-medium">
                                            Votre abonnement est valable jusqu'au
                                            <strong>{{ $subscription->ends_at->format('d/m/Y') }}</strong>.
                                        </p>
                                    @else
                                        <p class="text-sm text-teal-700 bg-teal-100 border border-teal-200 rounded-xl px-4 py-3 font-medium">
                                            Votre abonnement se renouvelle automatiquement. Aucune action requise.
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="px-8 py-2 pb-8 flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('dashboard.courses.index') }}" class="rp-btn rp-btn--teal flex-1">
                                    <span class="rp-btn__main">Accéder à mes cours</span>
                                    <span class="rp-btn__sub">Profiter de mon abonnement</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Billing link --}}
                    <div class="flex items-center justify-center">
                        <a href="{{ route('dashboard.billing.index') }}"
                           class="flex items-center gap-2 text-xs font-bold text-white/70
                                  hover:text-white transition-colors duration-150">
                            <ion-icon name="reader-outline" class="text-sm"></ion-icon>
                            Voir mes factures et détails d'abonnement
                            <ion-icon name="arrow-forward-outline" class="text-sm"></ion-icon>
                        </a>
                    </div>

                </div>
            @endif

        </div>
    </section>

    @if($canSubscribe)
        @push('modals')
            <script src="https://js.stripe.com/v3/"></script>
            <script>
                function couponForm() {
                    return {
                        code: '', loading: false, applied: false,
                        error: null, successMessage: '', discountLabel: '',

                        reset() {
                            if (this.applied) return;
                            this.error = null;
                            this.successMessage = '';
                            this.discountLabel = '';
                        },

                        async validateCoupon() {
                            const trimmed = this.code.trim();
                            if (!trimmed) return;
                            this.loading = true;
                            this.error   = null;
                            try {
                                const res = await fetch('{{ route("coupon.validate") }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                        'Accept': 'application/json',
                                    },
                                    body: JSON.stringify({ code: trimmed.toUpperCase() }),
                                });
                                const data = await res.json();
                                if (!res.ok || !data.valid) {
                                    this.error = data.message ?? 'Code promo invalide ou expiré.';
                                } else {
                                    this.applied        = true;
                                    this.successMessage = data.name           ?? 'Code promo appliqué !';
                                    this.discountLabel  = data.discount_label ?? '';
                                }
                            } catch {
                                this.error = 'Une erreur est survenue. Veuillez réessayer.';
                            } finally {
                                this.loading = false;
                            }
                        },

                        removeCoupon() {
                            this.code = ''; this.applied = false; this.error = null;
                            this.successMessage = ''; this.discountLabel = '';
                        },
                    };
                }

                const paymentForm   = document.getElementById('payment-form');
                const cardButton    = document.getElementById('card-button');
                const cardErrors    = document.getElementById('card-errors');
                const cardErrorsTxt = document.getElementById('card-errors-text');
                const btnDefault    = document.getElementById('btn-default');
                const btnLoading    = document.getElementById('btn-loading');

                const stripe   = Stripe('{{ config("cashier.key") }}');
                const elements = stripe.elements({
                    fonts: [{ cssSrc: 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&display=swap' }],
                });
                elements.update({ locale: 'fr' });

                const cardStyle = {
                    base: {
                        iconColor: '#3d7b74', color: '#322218',
                        fontFamily: 'Manrope, system-ui, sans-serif', fontWeight: '600', fontSize: '15px',
                        '::placeholder': { color: '#b5a597' },
                    },
                    invalid: { iconColor: '#ef4444', color: '#ef4444' },
                };

                // Three separate fields: card number, expiry (MM / AA) and CVC.
                const cardElement = elements.create('cardNumber', { style: cardStyle, showIcon: true, disableLink: true, placeholder: '1234 1234 1234 1234' });
                const cardExpiry  = elements.create('cardExpiry', { style: cardStyle, placeholder: 'MM / AA' });
                const cardCvc     = elements.create('cardCvc',    { style: cardStyle, placeholder: 'CVC' });

                cardElement.mount('#card-element');
                cardExpiry.mount('#card-expiry');
                cardCvc.mount('#card-cvc');

                const cardFieldErrors = {};
                [['number', cardElement], ['expiry', cardExpiry], ['cvc', cardCvc]].forEach(([name, field]) => {
                    field.addEventListener('change', (e) => {
                        cardFieldErrors[name] = e.error ? e.error.message : null;
                        const first = Object.values(cardFieldErrors).find(Boolean);
                        if (first) {
                            cardErrorsTxt.textContent = first;
                            cardErrors.classList.remove('hidden');
                        } else {
                            cardErrors.classList.add('hidden');
                        }
                    });
                });

                const cardHolderName = document.getElementById('card-holder-name');
                const clientSecret   = cardButton.dataset.secret;

                paymentForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    if (cardButton.disabled) return;

                    cardButton.disabled      = true;
                    btnDefault.style.display = 'none';
                    btnLoading.style.display = 'flex';
                    cardErrors.classList.add('hidden');

                    const { setupIntent, error } = await stripe.confirmCardSetup(clientSecret, {
                        payment_method: {
                            card: cardElement,
                            billing_details: { name: cardHolderName.value },
                        },
                    });

                    if (error) {
                        cardErrorsTxt.textContent = error.message;
                        cardErrors.classList.remove('hidden');
                        cardButton.disabled      = false;
                        btnDefault.style.display = '';
                        btnLoading.style.display = 'none';
                        return;
                    }

                    const input = document.createElement('input');
                    input.setAttribute('type',  'hidden');
                    input.setAttribute('name',  'payment_method');
                    input.setAttribute('value', setupIntent.payment_method);
                    paymentForm.appendChild(input);
                    paymentForm.submit();
                });
            </script>
        @endpush
    @endif

</x-guest-layout>
