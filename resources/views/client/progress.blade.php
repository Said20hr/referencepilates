<x-layouts.client>
    @php $memberDays = (int) $memberDays; @endphp
    <div class="min-h-screen pb-40">
        <div class="mx-auto px-6 xl:px-8 pt-12 pb-24">

            {{-- ── Page header ── --}}
            <div class="mb-10">
                <p class="rp-label mb-2">Mon espace</p>
                <h1 class="text-2xl font-bold text-gray-900">Ma progression</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Membre depuis <strong>{{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}</strong>
                    —
                    @if($memberDays === 0)
                        <strong>Tout juste arrivé(e) !</strong>
                    @elseif($memberDays < 7)
                        <strong>{{ $memberDays }} jour(s)</strong> d'aventure Pilates.
                    @elseif($memberDays < 30)
                        <strong>{{ (int) floor($memberDays / 7) }} semaine(s)</strong> d'aventure Pilates.
                    @elseif($memberDays < 365)
                        <strong>{{ (int) floor($memberDays / 30) }} mois</strong> d'aventure Pilates.
                    @else
                        <strong>{{ (int) floor($memberDays / 365) }} an(s)</strong> d'aventure Pilates.
                    @endif
                </p>
            </div>

            {{-- ══════════════════════════════════════════════════════
                 HERO STATS
            ══════════════════════════════════════════════════════ --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

                {{-- Videos seen --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-5">
                    <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center mb-3">
                        <ion-icon name="play-circle-outline" class="text-teal-600 text-xl"></ion-icon>
                    </div>
                    <p class="text-3xl font-black text-gray-900">{{ $totalSeen }}</p>
                    <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-widest">Cours vus</p>
                </div>

                {{-- Completed --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-5">
                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
                        <ion-icon name="checkmark-done-circle-outline" class="text-green-600 text-xl"></ion-icon>
                    </div>
                    <p class="text-3xl font-black text-gray-900">{{ $totalCompleted }}</p>
                    <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-widest">Complétés</p>
                </div>

                {{-- Streak --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-5
                            {{ $streak >= 3 ? 'ring-2 ring-orange-200' : '' }}">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center mb-3">
                        <ion-icon name="flame-outline" class="text-orange-500 text-xl"></ion-icon>
                    </div>
                    <div class="flex items-end gap-1">
                        <p class="text-3xl font-black text-gray-900">{{ $streak }}</p>
                        @if($streak >= 3)
                            <span class="text-orange-400 text-lg mb-0.5">🔥</span>
                        @endif
                    </div>
                    <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-widest">Jours consécutifs</p>
                </div>

                {{-- Avg / week --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-5">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
                        <ion-icon name="trending-up-outline" class="text-blue-500 text-xl"></ion-icon>
                    </div>
                    <p class="text-3xl font-black text-gray-900">{{ $avgPerWeek }}</p>
                    <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-widest">Cours / semaine</p>
                </div>

            </div>

            {{-- ══════════════════════════════════════════════════════
                 THIS WEEK vs LAST WEEK  +  7-DAY HEATMAP
            ═══════════════════════��══════════════════════════════ --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                {{-- This week vs last week --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5">
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Cette semaine</p>
                    <div class="flex items-end gap-6">
                        <div>
                            <p class="text-4xl font-black text-gray-900">{{ $thisWeek }}</p>
                            <p class="text-xs text-gray-400 mt-1">cours cette semaine</p>
                        </div>
                        <div class="flex flex-col">
                            @php $diff = $thisWeek - $lastWeek; $isUp = $diff >= 0; @endphp
                            <span class="text-sm font-bold {{ $isUp ? 'text-teal-600' : 'text-red-500' }}">
                                {{ $isUp ? '+' : '' }}{{ $diff }} vs sem. passée
                            </span>
                            <span class="text-xs text-gray-400 mt-0.5">{{ $lastWeek }} la semaine dernière</span>
                        </div>
                    </div>

                    {{-- Mini bar comparison --}}
                    <div class="mt-5 space-y-2">
                        @php $maxW = max($thisWeek, $lastWeek, 1); @endphp
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-gray-400 w-20 shrink-0">Cette sem.</span>
                            <div class="flex-1 bg-gray-100 rounded-full h-2">
                                <div class="bg-teal-500 h-2 rounded-full transition-all"
                                     style="width: {{ min(100, ($thisWeek / $maxW) * 100) }}%"></div>
                            </div>
                            <span class="text-xs font-bold text-gray-700 w-4">{{ $thisWeek }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-gray-400 w-20 shrink-0">Sem. passée</span>
                            <div class="flex-1 bg-gray-100 rounded-full h-2">
                                <div class="bg-gray-300 h-2 rounded-full transition-all"
                                     style="width: {{ min(100, ($lastWeek / $maxW) * 100) }}%"></div>
                            </div>
                            <span class="text-xs font-bold text-gray-700 w-4">{{ $lastWeek }}</span>
                        </div>
                    </div>
                </div>

                {{-- 7-day activity + streak stats --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5">
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Activité — 7 derniers jours</p>

                    <div class="flex items-end gap-2 mb-5">
                        @foreach($last7Days as $day)
                            <div class="flex-1 flex flex-col items-center gap-1.5">
                                <div class="w-full rounded-lg h-8 transition-all
                                    {{ $day['active'] ? 'bg-teal-500' : 'bg-gray-100' }}"></div>
                                <span class="text-xs font-semibold {{ $day['active'] ? 'text-teal-600' : 'text-gray-400' }}">
                                    {{ $day['date'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="text-center">
                            <p class="text-xl font-black text-gray-900">{{ $streak }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">Série actuelle</p>
                        </div>
                        <div class="w-px h-8 bg-gray-100"></div>
                        <div class="text-center">
                            <p class="text-xl font-black text-gray-900">{{ $longestStreak }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">Meilleure série</p>
                        </div>
                        <div class="w-px h-8 bg-gray-100"></div>
                        <div class="text-center">
                            <p class="text-xl font-black text-gray-900">
                                @if($memberDays === 0) 0j
                                @elseif($memberDays < 7) {{ $memberDays }}j
                                @elseif($memberDays < 30) {{ (int) floor($memberDays / 7) }}sem
                                @elseif($memberDays < 365) {{ (int) floor($memberDays / 30) }}mois
                                @else {{ (int) floor($memberDays / 365) }}an
                                @endif
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">Membre depuis</p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ══════════════════════════════════════════════════════
                 12-WEEK ACTIVITY CHART
            ══════════════════════════════════════════════════════ --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5 mb-6">
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-5">Activité — 12 dernières semaines</p>

                @php $chartMax = $weeklyActivity->max('count') ?: 1; @endphp
                <div class="flex items-end gap-1.5 h-24">
                    @foreach($weeklyActivity as $week)
                        @php $height = max(4, ($week['count'] / $chartMax) * 100); @endphp
                        <div class="flex-1 flex flex-col items-center justify-end gap-1 group relative" style="height:100%;">
                            {{-- Tooltip --}}
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1 hidden group-hover:flex
                                        items-center justify-center bg-gray-900 text-white text-xs font-bold
                                        rounded-lg px-2 py-1 whitespace-nowrap z-10 pointer-events-none">
                                {{ $week['count'] }} cours
                            </div>
                            <div class="w-full rounded-t-md transition-all
                                {{ $week['count'] > 0 ? 'bg-teal-500 hover:bg-teal-600' : 'bg-gray-100' }}"
                                 style="height: {{ $height }}%; background: {{ $week['count'] > 0 ? '#3f7d74' : '#efe9e3' }};"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-center gap-1.5 mt-2">
                    @foreach($weeklyActivity as $week)
                        <div class="flex-1 text-center">
                            <span class="text-xs text-gray-300">{{ $week['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ══════════════════════════════════════════════════════
                 MILESTONES  +  RECENT VIDEOS
            ═���════════════════════════════════════════════════════ --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Milestones --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-sm font-bold text-gray-800">Paliers</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Débloquez chaque palier en complétant des cours.</p>
                    </div>
                    <div class="px-6 py-4 space-y-4">
                        @foreach($milestones as $milestone)
                            @php
                                $reached  = $totalSeen >= $milestone['target'];
                                $progress = min(100, ($totalSeen / $milestone['target']) * 100);
                            @endphp
                            <div class="flex items-center gap-4">
                                <div class="shrink-0 w-9 h-9 rounded-xl flex items-center justify-center
                                    {{ $reached ? 'bg-teal-500' : 'bg-gray-100' }}">
                                    <ion-icon name="{{ $milestone['icon'] }}"
                                              class="text-sm {{ $reached ? 'text-white' : 'text-gray-400' }}"></ion-icon>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-bold {{ $reached ? 'text-gray-800' : 'text-gray-400' }}">
                                            {{ $milestone['label'] }}
                                        </span>
                                        <span class="text-xs font-bold {{ $reached ? 'text-teal-600' : 'text-gray-400' }}">
                                            {{ $reached ? '✓ Débloqué' : min($totalSeen, $milestone['target']) . ' / ' . $milestone['target'] }}
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                                        <div class="h-1.5 rounded-full transition-all
                                            {{ $reached ? 'bg-teal-500' : 'bg-gray-300' }}"
                                             style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Recent videos --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-sm font-bold text-gray-800">Derniers cours vus</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Vos 5 dernières sessions.</p>
                    </div>

                    @if($recentVideos->isEmpty())
                        <div class="px-6 py-12 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
                                <ion-icon name="videocam-outline" class="text-xl text-gray-300"></ion-icon>
                            </div>
                            <p class="text-sm font-bold text-gray-400">Aucun cours vu pour l'instant</p>
                            <p class="text-xs text-gray-400 mt-1">Commencez dès aujourd'hui !</p>
                        </div>
                    @else
                        <div class="divide-y divide-gray-50">
                            @foreach($recentVideos as $video)
                                <div class="flex items-center gap-4 px-6 py-4">
                                    <div class="shrink-0 w-9 h-9 rounded-xl bg-gray-900 flex items-center justify-center">
                                        @if($video->completed)
                                            <ion-icon name="checkmark-circle-outline" class="text-teal-400 text-sm"></ion-icon>
                                        @else
                                            <ion-icon name="play-outline" class="text-white text-sm"></ion-icon>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-gray-800 truncate">
                                            {{ $video->video_name ?? 'Cours #' . $video->video_id }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            {{ $video->date ? \Carbon\Carbon::parse($video->date)->format('d/m/Y') : '—' }}
                                        </p>
                                    </div>
                                    <span class="shrink-0 text-xs font-bold px-2.5 py-1 rounded-full border
                                        {{ $video->completed
                                            ? 'bg-teal-100 text-teal-700 border-teal-200'
                                            : 'bg-gray-100 text-gray-500 border-gray-200' }}">
                                        {{ $video->completed ? 'Complété' : 'En cours' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>

            {{-- ── Motivational footer ── --}}
            @if($totalSeen > 0)
                @php
                    $message = match(true) {
                        $streak >= 7     => ['🏆 Série incroyable !', "Vous êtes en feu ! {$streak} jours consécutifs, continuez comme ça."],
                        $streak >= 3     => ['🔥 Vous êtes sur une lancée !', "Déjà {$streak} jours d'affilée. Ne brisez pas votre série !"],
                        $totalSeen >= 50 => ['⭐ Pilates expert !', "Plus de 50 cours au compteur, vous êtes un(e) vrai(e) passionné(e)."],
                        $totalSeen >= 10 => ['💪 Bel engagement !', "10 cours et plus — votre corps vous remercie chaque jour."],
                        default          => ['👋 Bienvenue dans votre parcours !', "Chaque cours compte. Revenez régulièrement pour progresser."],
                    };
                @endphp
                <div class="flex items-center gap-4 p-5 mt-6 bg-gray-900 rounded-2xl">
                    <div class="shrink-0 text-2xl">{{ explode(' ', $message[0])[0] }}</div>
                    <div>
                        <p class="text-sm font-bold text-white">{{ $message[0] }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $message[1] }}</p>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-layouts.client>
