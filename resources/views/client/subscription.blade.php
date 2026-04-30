<x-layouts.client>
    <div class="min-h-screen bg-gray-50 py-10 px-4 xl:px-10">
        <div class="max-w-4xl mx-auto space-y-6">

            {{-- ── Page header ── --}}
            <div class="mb-8">
                <p class="rp-label mb-2">Mon espace</p>
                <h1 class="text-2xl font-bold text-gray-900">Mon abonnement</h1>
                <p class="text-sm text-gray-500 mt-1">Gérez votre abonnement et vos informations de facturation.</p>
            </div>

            {{-- ── VIP / free trial banner ── --}}
            @if(auth()->user()->vip > (\Carbon\Carbon::parse(auth()->user()->created_at)->diffInDays(\Carbon\Carbon::now())))
                @php
                    $daysLeft = auth()->user()->vip - \Carbon\Carbon::parse(auth()->user()->created_at)->diffInDays(\Carbon\Carbon::now());
                    $expiresAt = now()->addDays($daysLeft)->format('d/m/Y');
                @endphp
                <div class="flex items-center gap-4 p-5 bg-teal-50 border border-teal-200 rounded-2xl">
                    <div class="shrink-0 w-11 h-11 rounded-xl bg-teal-500 flex items-center justify-center shadow-sm shadow-teal-200">
                        <ion-icon name="gift-outline" class="text-white text-xl"></ion-icon>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-teal-800">Accès offert actif</p>
                        <p class="text-xs text-teal-600 mt-0.5">
                            Votre accès gratuit de <span class="font-bold">{{ auth()->user()->vip }} jours</span>
                            expire le <span class="font-bold">{{ $expiresAt }}</span>
                            — encore <span class="font-bold">{{ $daysLeft }} jour(s)</span> restant(s).
                        </p>
                    </div>
                    <span class="shrink-0 text-xs font-bold text-teal-700 bg-teal-100 px-3 py-1.5 rounded-full">
                {{ $daysLeft }}j restants
            </span>
                </div>
            @endif

            {{-- ── No subscriptions ── --}}
            @if($subscriptions->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4">
                        <ion-icon name="card-outline" class="text-3xl text-gray-300"></ion-icon>
                    </div>
                    <h3 class="text-base font-bold text-gray-700">Aucun abonnement actif</h3>
                    <p class="text-sm text-gray-400 mt-1 mb-6">Rejoignez Référence Pilates pour accéder à tous nos cours.</p>
                    <a href="{{ route('register') }}" class="rp-btn rp-btn--teal inline-flex">
                        <span class="rp-btn__main">Commencer maintenant</span>
                        <span class="rp-btn__sub">14 jours gratuits · Sans engagement</span>
                    </a>
                </div>

            @else

                @foreach($subscriptions as $subscription)
                    @php
                        $plan = App\Models\Plan::first();

                        // Status logic
                        $isActive      = auth()->user()->subscribed($plan->stripe_name ?? '')
                                         && !$subscription->onGracePeriod();
                        $isGrace       = $subscription->onGracePeriod();
                        $isTrial       = !$isGrace && $subscription->onTrial();
                        $isEnded       = $subscription->ended();

                        $statusLabel = match(true) {
                            $isGrace  => 'Période de grâce',
                            $isTrial  => 'Période d\'essai',
                            $isActive => 'Actif',
                            $isEnded  => 'Expiré',
                            default   => ucfirst($subscription->stripe_status ?? ''),
                        };
                        $statusColor = match(true) {
                            $isGrace  => 'bg-amber-100 text-amber-700 border-amber-200',
                            $isTrial  => 'bg-blue-100 text-blue-700 border-blue-200',
                            $isActive => 'bg-teal-100 text-teal-700 border-teal-200',
                            $isEnded  => 'bg-red-100 text-red-600 border-red-200',
                            default   => 'bg-gray-100 text-gray-600 border-gray-200',
                        };
                        $iconColor = match(true) {
                            $isGrace  => 'bg-amber-500',
                            $isTrial  => 'bg-blue-500',
                            $isActive => 'bg-teal-600',
                            $isEnded  => 'bg-red-500',
                            default   => 'bg-gray-500',
                        };
                    @endphp

                    {{-- ── Subscription card ── --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                        {{-- Card header --}}
                        <div class="flex items-center gap-4 px-6 py-5 border-b border-gray-100">
                            <div class="shrink-0 w-12 h-12 rounded-xl {{ $iconColor }} flex items-center justify-center shadow-sm">
                                <ion-icon name="card-outline" class="text-white text-xl"></ion-icon>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h2 class="text-base font-bold text-gray-800">{{ $subscription->name }}</h2>
                                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                                </div>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $plan->name ?? '' }}</p>
                            </div>
                            <a href="{{ route('dashboard.historique.index') }}"
                               class="hidden sm:flex items-center gap-1.5 text-xs font-bold text-teal-600
                          hover:text-teal-700 transition-colors duration-150">
                                <ion-icon name="reader-outline" class="text-sm"></ion-icon>
                                Factures
                            </a>
                        </div>

                        {{-- Details grid --}}
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-px bg-gray-100">

                            <div class="bg-white px-5 py-4">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Statut Stripe</p>
                                <p class="text-sm font-bold text-gray-700">{{ ucfirst($subscription->stripe_status ?? '—') }}</p>
                            </div>

                            <div class="bg-white px-5 py-4">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Souscrit le</p>
                                <p class="text-sm font-bold text-gray-700">
                                    {{ $subscription->created_at ? $subscription->created_at->format('d/m/Y') : '—' }}
                                </p>
                            </div>

                            <div class="bg-white px-5 py-4">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">
                                    @if($isGrace) Fin de grâce
                                    @elseif($isTrial) Fin d'essai
                                    @else Expire le
                                    @endif
                                </p>
                                <p class="text-sm font-bold {{ $isEnded ? 'text-red-600' : 'text-gray-700' }}">
                                    @if($isGrace && $subscription->ends_at)
                                        {{ $subscription->ends_at->format('d/m/Y') }}
                                    @elseif($isTrial && $subscription->trial_ends_at)
                                        {{ $subscription->trial_ends_at->format('d/m/Y') }}
                                    @elseif($subscription->ends_at)
                                        {{ $subscription->ends_at->format('d/m/Y') }}
                                    @else
                                        Renouvellement auto
                                    @endif
                                </p>
                            </div>

                            <div class="bg-white px-5 py-4">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Mis à jour</p>
                                <p class="text-sm font-bold text-gray-700">
                                    {{ $subscription->updated_at ? $subscription->updated_at->format('d/m/Y') : '—' }}
                                </p>
                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-between gap-4 px-6 py-4 bg-gray-50 border-t border-gray-100">

                            <p class="text-xs text-gray-400 font-mono truncate hidden sm:block">
                                ID : {{ $subscription->stripe_id }}
                            </p>

                            <div class="flex items-center gap-3 ml-auto">

                                {{-- Resume (grace period) --}}
                                @if($isGrace)
                                    <form action="{{ route('dashboard.resume', $subscription->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Confirmer la reprise de votre abonnement ?')">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                                class="flex items-center gap-1.5 text-xs font-bold text-teal-700
                                           bg-teal-100 hover:bg-teal-200 px-4 py-2 rounded-xl
                                           transition-colors duration-150">
                                            <ion-icon name="refresh-outline" class="text-sm"></ion-icon>
                                            Reprendre l'abonnement
                                        </button>
                                    </form>

                                    {{-- Cancel (trial or active) --}}
                                @elseif($isTrial || $isActive)
                                    <form action="{{ route('dashboard.cancel', $subscription->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir résilier votre abonnement ? Cette action est irréversible.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="flex items-center gap-1.5 text-xs font-bold text-red-600
                                           bg-red-50 hover:bg-red-100 px-4 py-2 rounded-xl
                                           border border-red-100 transition-colors duration-150">
                                            <ion-icon name="close-circle-outline" class="text-sm"></ion-icon>
                                            Résilier l'abonnement
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('dashboard.historique.index') }}"
                                   class="sm:hidden flex items-center gap-1.5 text-xs font-bold text-teal-600
                              bg-teal-50 hover:bg-teal-100 px-4 py-2 rounded-xl
                              transition-colors duration-150">
                                    <ion-icon name="reader-outline" class="text-sm"></ion-icon>
                                    Factures
                                </a>

                            </div>
                        </div>

                    </div>
                @endforeach

            @endif

            {{-- ── Help box ── --}}
            <div class="flex items-center gap-4 p-5 bg-white border border-gray-100 rounded-2xl shadow-sm">
                <div class="shrink-0 w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">
                    <ion-icon name="help-circle-outline" class="text-gray-500 text-lg"></ion-icon>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-bold text-gray-700">Besoin d'aide ?</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Pour toute question concernant votre abonnement, contactez notre support.
                    </p>
                </div>
                <a href="{{ route('contact') }}"
                   class="shrink-0 text-xs font-bold text-teal-600 hover:text-teal-700
                  transition-colors duration-150 flex items-center gap-1">
                    Nous contacter
                    <ion-icon name="arrow-forward-outline" class="text-sm"></ion-icon>
                </a>
            </div>

        </div>
    </div>
</x-layouts.client>
