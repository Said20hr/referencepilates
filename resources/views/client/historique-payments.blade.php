<x-layouts.client>
    <div class="min-h-screen pb-40">
        <div class="mx-auto px-6 xl:px-8 pt-12 pb-24">

            {{-- ── Page header ── --}}
            <div class="mb-8">
                <p class="rp-label mb-2">Mon espace</p>
                <h1 class="text-2xl font-bold text-gray-900">Historique des paiements</h1>
                <p class="text-sm text-gray-500 mt-1">Tous les prélèvements effectués sur votre compte.</p>
            </div>

            @if(count($invoices) > 0)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                    {{-- Card header --}}
                    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold text-gray-800">Factures</h2>
                            <p class="text-xs text-gray-400 mt-0.5">Retrouvez ici l'ensemble de vos factures Référence Pilates.</p>
                        </div>
                        <span class="text-xs font-bold text-gray-400 bg-gray-100 px-3 py-1.5 rounded-full">
                            {{ count($invoices) }} facture(s)
                        </span>
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="text-left text-xs font-bold uppercase tracking-widest text-gray-400 px-6 py-3">Raison</th>
                                <th class="text-left text-xs font-bold uppercase tracking-widest text-gray-400 px-4 py-3">Date</th>
                                <th class="text-left text-xs font-bold uppercase tracking-widest text-gray-400 px-4 py-3">Montant</th>
                                <th class="text-left text-xs font-bold uppercase tracking-widest text-gray-400 px-4 py-3">Plan</th>
                                <th class="text-left text-xs font-bold uppercase tracking-widest text-gray-400 px-4 py-3">Statut</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                            @foreach($invoices as $invoice)
                                @php
                                    $isTrial      = $invoice->total <= 0;
                                    $isSubscriptionCreate = $invoice->billing_reason === 'subscription_create';

                                    // Trial days calculation
                                    $trialEnd   = $invoice->subscription?->trial_end ?? null;
                                    $trialLabel = null;
                                    if ($isTrial && $trialEnd) {
                                        $trialEndDate = \Carbon\Carbon::createFromTimestamp($trialEnd);
                                        if ($trialEndDate->isFuture()) {
                                            $daysLeft   = (int) now()->diffInDays($trialEndDate, false);
                                            $trialLabel = $daysLeft . ' jour(s) restant(s)';
                                        } else {
                                            $trialLabel = 'Essai terminé le ' . $trialEndDate->format('d/m/Y');
                                        }
                                    }

                                    $statusColor = match(true) {
                                        $isTrial                             => 'bg-blue-100 text-blue-700 border-blue-200',
                                        $invoice->status === 'paid'          => 'bg-teal-100 text-teal-700 border-teal-200',
                                        $invoice->status === 'open'          => 'bg-amber-100 text-amber-700 border-amber-200',
                                        $invoice->status === 'uncollectible' => 'bg-red-100 text-red-700 border-red-200',
                                        default                              => 'bg-gray-100 text-gray-500 border-gray-200',
                                    };
                                    $statusLabel = match(true) {
                                        $isTrial                             => 'Essai gratuit',
                                        $invoice->status === 'paid'          => 'Payé',
                                        $invoice->status === 'open'          => 'En attente',
                                        $invoice->status === 'uncollectible' => 'Échoué',
                                        default                              => ucfirst($invoice->status),
                                    };
                                    $reasonLabel = match($invoice->billing_reason) {
                                        'subscription_create' => 'Création d\'abonnement',
                                        'subscription_cycle'  => 'Renouvellement mensuel',
                                        'subscription_update' => 'Mise à jour d\'abonnement',
                                        default               => ucfirst(str_replace('_', ' ', $invoice->billing_reason ?? '—')),
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">

                                    {{-- Reason --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-lg {{ $isTrial ? 'bg-blue-100' : 'bg-gray-100' }} flex items-center justify-center shrink-0">
                                                <ion-icon name="{{ $isTrial ? 'hourglass-outline' : ($isSubscriptionCreate ? 'add-circle-outline' : 'refresh-outline') }}"
                                                          class="text-sm {{ $isTrial ? 'text-blue-500' : 'text-gray-500' }}"></ion-icon>
                                            </div>
                                            <span class="font-semibold text-gray-700">{{ $reasonLabel }}</span>
                                        </div>
                                    </td>

                                    {{-- Date --}}
                                    <td class="px-4 py-4 text-sm text-gray-600 font-semibold">
                                        {{ $invoice->date()->format('d/m/Y') }}
                                    </td>

                                    {{-- Amount --}}
                                    <td class="px-4 py-4">
                                        @if($isTrial)
                                            <div>
                                                <p class="text-sm font-bold text-blue-600">Gratuit</p>
                                                @if($trialLabel)
                                                    <p class="text-xs text-blue-400 mt-0.5">{{ $trialLabel }}</p>
                                                @endif
                                            </div>
                                        @else
                                            <p class="text-sm font-bold text-gray-800">{{ number_format($invoice->total / 100, 2, ',', ' ') }} €</p>
                                        @endif
                                    </td>

                                    {{-- Plan --}}
                                    <td class="px-4 py-4">
                                            <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                                                Mensuel
                                            </span>
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-4 py-4">
                                            <span class="text-xs font-bold px-2.5 py-1 rounded-full border {{ $statusColor }}">
                                                {{ $statusLabel }}
                                            </span>
                                    </td>

                                    {{-- Action --}}
                                    <td class="px-4 py-4 text-right">
                                        @if($invoice->hosted_invoice_url && !$isTrial)
                                            <a href="{{ $invoice->hosted_invoice_url }}" target="_blank"
                                               class="inline-flex items-center gap-1 text-xs font-bold text-teal-600
                                                          hover:text-teal-700 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                                Voir la facture
                                            </a>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

            @else
                {{-- Empty state --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4">
                        <ion-icon name="receipt-outline" class="text-2xl text-gray-300"></ion-icon>
                    </div>
                    <p class="text-sm font-bold text-gray-500">Aucune facture disponible</p>
                    <p class="text-xs text-gray-400 mt-1">Vos factures apparaîtront ici après chaque renouvellement.</p>
                </div>
            @endif

            {{-- ── Help ── --}}
            <div class="flex items-center gap-4 p-5 mt-6 bg-white border border-gray-100 rounded-2xl shadow-sm">
                <div class="shrink-0 w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">
                    <ion-icon name="help-circle-outline" class="text-gray-500 text-lg"></ion-icon>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-bold text-gray-700">Besoin d'aide avec une facture ?</p>
                    <p class="text-xs text-gray-400 mt-0.5">Pour toute question concernant vos factures ou paiements, notre support est disponible.</p>
                </div>
                <a href="{{ route('dashboard.contacts.index') }}"
                   class="shrink-0 text-xs font-bold text-teal-600 hover:text-teal-700 transition-colors flex items-center gap-1">
                    Nous contacter
                    <ion-icon name="arrow-forward-outline" class="text-sm"></ion-icon>
                </a>
            </div>

        </div>
    </div>
</x-layouts.client>
