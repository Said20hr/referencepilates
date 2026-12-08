@php($s = $this->getStats())
<x-filament-panels::page>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:16px;">
        @foreach ([
            ['Membres qui l\'ont ouverte', number_format($s['viewers'], 0, ',', ' '), 'Classée '.$s['rank'].'e sur '.$s['total_videos'].' vidéos'],
            ['Vue en entier', number_format($s['seen'], 0, ',', ' '), $s['completion'].' % des membres'],
            ['En cours', number_format($s['in_progress'], 0, ',', ' '), $s['avg_progress'] !== null ? 'Progression moyenne '.$s['avg_progress'].' %' : 'Suivi depuis la mise à jour'],
            ['30 derniers jours', number_format($s['last30'], 0, ',', ' '), 'membres actifs sur cette vidéo'],
        ] as [$label, $value, $hint])
            <x-filament::section>
                <div style="font-size:13px;opacity:.7;">{{ $label }}</div>
                <div style="font-size:28px;font-weight:700;margin-top:4px;">{{ $value }}</div>
                <div style="font-size:12px;opacity:.6;margin-top:2px;">{{ $hint }}</div>
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::section heading="Nouveaux spectateurs par semaine (12 semaines)">
        @php($max = max(1, max($s['weeks'])))
        <div style="display:flex;align-items:flex-end;gap:8px;height:140px;padding-top:8px;">
            @foreach ($s['weeks'] as $week => $count)
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:6px;height:100%;justify-content:flex-end;"
                     title="Semaine du {{ \Carbon\Carbon::parse($week)->format('d/m') }} : {{ $count }}">
                    <span style="font-size:11px;opacity:.7;">{{ $count ?: '' }}</span>
                    <div style="width:100%;max-width:38px;border-radius:6px 6px 2px 2px;background:#3d7b74;height:{{ max(2, round($count / $max * 100)) }}%;"></div>
                    <span style="font-size:10px;opacity:.6;">{{ \Carbon\Carbon::parse($week)->format('d/m') }}</span>
                </div>
            @endforeach
        </div>
    </x-filament::section>

    {{ $this->table }}
</x-filament-panels::page>
