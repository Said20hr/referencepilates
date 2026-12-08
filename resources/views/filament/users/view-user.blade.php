<x-filament-panels::page>
    @php
        $d = fn ($date, $fmt = 'd/m/Y') => $date ? \Illuminate\Support\Carbon::parse($date)->format($fmt) : '—';
        $statusColor = ['success' => '#16a34a', 'warning' => '#d97706', 'danger' => '#dc2626', 'info' => '#0284c7', 'gray' => '#6b7280'][$access['color']] ?? '#6b7280';
        $card = 'display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.75rem;';
        $tile = 'padding:.9rem 1rem;border-radius:.9rem;background:rgba(127,127,127,.07);';
        $k = 'font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;opacity:.6;margin-bottom:.25rem;';
        $v = 'font-size:1.05rem;font-weight:600;';
        $row = 'display:flex;justify-content:space-between;gap:1rem;padding:.55rem 0;border-bottom:1px solid rgba(127,127,127,.15);font-size:.85rem;';
    @endphp

    {{-- Identity --}}
    <x-filament::section>
        <div style="display:flex;gap:1.25rem;align-items:center;flex-wrap:wrap;">
            <img src="{{ $photo }}" alt="" style="width:72px;height:72px;border-radius:50%;object-fit:cover;">
            <div style="flex:1;min-width:220px;">
                <div style="font-size:1.35rem;font-weight:700;">{{ trim($user->firstName.' '.$user->lastName) ?: $user->name }}</div>
                <div style="opacity:.75;font-size:.9rem;">{{ $user->email }}@if($user->username) · @{{ $user->username }}@endif</div>
                <div style="opacity:.6;font-size:.8rem;margin-top:.2rem;">
                    {{ $user->phone ?: 'Pas de téléphone' }} · {{ $user->location ?: 'Ville non renseignée' }} · Inscrit le {{ $d($user->created_at) }}
                    · Email {{ $user->email_verified_at ? 'vérifié' : 'non vérifié' }}
                </div>
            </div>
            <div style="text-align:right;">
                <span style="display:inline-block;padding:.3rem .8rem;border-radius:999px;font-size:.8rem;font-weight:700;color:{{ $statusColor }};background:{{ $statusColor }}1f;">{{ $access['label'] }}</span>
                <div style="font-size:.8rem;opacity:.7;margin-top:.4rem;">Dernière connexion : {{ $lastSeen ? $lastSeen->format('d/m/Y à H:i') : '—' }}</div>
            </div>
        </div>
    </x-filament::section>

    {{-- Access --}}
    <x-filament::section>
        <x-slot name="heading">Abonnement et accès</x-slot>
        <div style="{{ $card }}">
            <div style="{{ $tile }}"><div style="{{ $k }}">Type</div><div style="{{ $v }}">{{ $access['label'] }}</div></div>
            <div style="{{ $tile }}"><div style="{{ $k }}">Depuis le</div><div style="{{ $v }}">{{ $d($access['since']) }}</div></div>
            <div style="{{ $tile }}"><div style="{{ $k }}">{{ $access['until_note'] ?? 'Fin' }}</div><div style="{{ $v }}">{{ $d($access['until']) }}</div></div>
            <div style="{{ $tile }}"><div style="{{ $k }}">Carte enregistrée</div><div style="{{ $v }}">{{ $user->pm_last_four ? ucfirst((string) $user->pm_type).' •••• '.$user->pm_last_four : '—' }}</div></div>
            <div style="{{ $tile }}"><div style="{{ $k }}">Essai gratuit</div><div style="{{ $v }}">{{ $user->trial_used ? 'Déjà utilisé' : 'Pas encore utilisé' }}</div></div>
        </div>

        @if($history->isNotEmpty() || $grants->isNotEmpty())
            <div style="margin-top:1rem;">
                <div style="{{ $k }}">Historique</div>
                @foreach($history as $sub)
                    <div style="{{ $row }}">
                        <span>Abonnement Stripe · {{ ['active' => 'actif', 'trialing' => 'essai', 'past_due' => 'paiement en retard', 'canceled' => 'terminé', 'incomplete' => 'incomplet', 'incomplete_expired' => 'expiré', 'manual' => 'manuel', 'unpaid' => 'impayé'][$sub->stripe_status] ?? $sub->stripe_status }}</span>
                        <span style="opacity:.7;">du {{ $d($sub->created_at) }} @if($sub->trial_ends_at) · essai jusqu’au {{ $d($sub->trial_ends_at) }} @endif @if($sub->ends_at) · fin le {{ $d($sub->ends_at) }} @endif</span>
                    </div>
                @endforeach
                @foreach($grants as $g)
                    <div style="{{ $row }}">
                        <span>Accès offert{{ $g->reason ? ' · '.$g->reason : '' }}{{ $g->revoked_at ? ' · retiré' : '' }}</span>
                        <span style="opacity:.7;">du {{ $d($g->starts_at) }} au {{ $g->ends_at ? $d($g->ends_at) : 'sans date de fin' }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>

    {{-- Practice --}}
    <x-filament::section>
        <x-slot name="heading">Pratique et statistiques</x-slot>
        <div style="{{ $card }}">
            <div style="{{ $tile }}"><div style="{{ $k }}">Séances vues</div><div style="{{ $v }}">{{ $stats['seen'] }}</div></div>
            <div style="{{ $tile }}"><div style="{{ $k }}">En cours</div><div style="{{ $v }}">{{ $stats['progress'] }}</div></div>
            <div style="{{ $tile }}"><div style="{{ $k }}">Jours actifs (30 j)</div><div style="{{ $v }}">{{ $stats['activeDays'] }}</div></div>
            <div style="{{ $tile }}"><div style="{{ $k }}">Séances planifiées</div><div style="{{ $v }}">{{ $stats['planned'] }} <span style="font-size:.8rem;opacity:.6;">({{ $stats['plannedDone'] }} faites)</span></div></div>
        </div>
        @if($topCategories->isNotEmpty())
            <p style="font-size:.85rem;margin-top:.9rem;opacity:.8;">Catégories préférées :
                @foreach($topCategories as $name => $total)<strong>{{ $name }}</strong> ({{ $total }})@if(! $loop->last), @endif @endforeach
            </p>
        @endif
    </x-filament::section>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:1.5rem;">
        <x-filament::section>
            <x-slot name="heading">Dernières vidéos regardées</x-slot>
            @forelse($recent as $w)
                <div style="{{ $row }}">
                    <span style="min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $w->video?->title ?? $w->video_name ?? 'Vidéo supprimée' }}</span>
                    <span style="flex:none;opacity:.7;">{{ $w->isSeen() ? 'Vue' : $w->progress.' %' }} · {{ $d($w->last_watched_at ?? $w->updated_at) }}</span>
                </div>
            @empty
                <p style="opacity:.6;font-size:.85rem;">Aucune vidéo regardée pour l’instant.</p>
            @endforelse
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Mon programme (calendrier)</x-slot>
            @forelse($planned as $p)
                <div style="{{ $row }}">
                    <span style="min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $p->video?->title ?? 'Vidéo' }}</span>
                    <span style="flex:none;opacity:.7;">{{ $d($p->scheduled_on) }}{{ $p->scheduled_at ? ' à '.substr($p->scheduled_at, 0, 5) : '' }} · {{ $p->completed_at ? 'faite' : ($p->scheduled_on < now()->toDateString() ? 'manquée' : 'prévue') }}</span>
                </div>
            @empty
                <p style="opacity:.6;font-size:.85rem;">Aucune séance planifiée.</p>
            @endforelse
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Connexions</x-slot>
            @forelse($logins as $l)
                <div style="{{ $row }}">
                    <span>{{ $l->device ?: \App\Models\AccountLogin::deviceLabel($l->user_agent) }}</span>
                    <span style="opacity:.7;">{{ $d($l->created_at, 'd/m/Y H:i') }}{{ $l->replaced_other_device ? ' · a remplacé un autre appareil' : '' }}</span>
                </div>
            @empty
                <p style="opacity:.6;font-size:.85rem;">Aucune connexion enregistrée.</p>
            @endforelse
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Questions posées</x-slot>
            @forelse($questions as $q)
                <div style="{{ $row }}">
                    <span style="min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $q->subject ?: \Illuminate\Support\Str::limit($q->question, 60) }}</span>
                    <span style="flex:none;opacity:.7;">{{ $d($q->created_at) }} · {{ $q->answer ? 'répondu' : 'en attente' }}</span>
                </div>
            @empty
                <p style="opacity:.6;font-size:.85rem;">Aucune question.</p>
            @endforelse
        </x-filament::section>
    </div>
</x-filament-panels::page>
