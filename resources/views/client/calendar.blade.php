<x-layouts.client title_page="Mon programme">
@php
    $fmtDay = fn ($d) => ucfirst($d->locale('fr')->translatedFormat('l j F'));
@endphp

<div class="min-h-screen pb-32">
    <div class="mx-auto px-6 xl:px-8 pt-12 pb-16 max-w-[1400px]">

        {{-- ── Header ── --}}
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <p class="rp-label mb-3">Mon espace</p>
                <h1 class="rp-heading rp-heading--sm mb-2">Mon programme</h1>
                <p class="rp-body-text max-w-2xl" style="font-size:15px;">
                    Planifiez vos séances : vous recevez un email le matin du jour prévu, puis un rappel avant l'heure choisie.
                    Une vidéo regardée jusqu'au bout est cochée automatiquement.
                </p>
            </div>
            <button type="button" class="rp-btn rp-btn--teal" style="padding:14px 26px;" data-open-planner>
                <span class="rp-btn__main">+ Planifier une séance</span>
            </button>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-teal-100 bg-teal-50 px-5 py-3 text-sm font-semibold text-teal-800">{{ session('success') }}</div>
        @endif

        {{-- ── Today + stats ── --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">

            <div class="xl:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="rp-label mb-1">Aujourd'hui</p>
                        <p class="text-lg font-bold text-gray-900">{{ $fmtDay(\App\Models\PlannedSession::localNow()) }}</p>
                    </div>
                    @if ($today->isNotEmpty())
                        <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-teal-50 text-teal-700">
                            {{ $today->whereNotNull('completed_at')->count() }} / {{ $today->count() }} faite{{ $today->count() > 1 ? 's' : '' }}
                        </span>
                    @endif
                </div>

                @forelse ($today as $session)
                    @php($v = $session->video)
                    <div class="flex items-center gap-4 py-3 {{ ! $loop->first ? 'border-t border-gray-100' : '' }}">
                        <a href="{{ $v ? route('dashboard.courses.show', $v->vimeo_link) : '#' }}" class="relative shrink-0 w-36 aspect-video rounded-xl overflow-hidden bg-gray-100">
                            @if ($v?->image)
                                <img src="{{ asset('storage/'.$v->image) }}" alt="" class="w-full h-full object-cover {{ $session->completed_at ? 'brightness-75' : '' }}">
                            @endif
                            @if ($session->completed_at)
                                <span class="absolute inset-0 flex items-center justify-center">
                                    <span class="w-9 h-9 rounded-full bg-white flex items-center justify-center shadow"><svg class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></span>
                                </span>
                            @endif
                        </a>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-900 leading-snug line-clamp-2">{{ $v?->title ?? 'Vidéo' }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $session->scheduled_at ? substr($session->scheduled_at, 0, 5) : 'Dans la journée' }}
                                @if ($v?->duration) · {{ $v->duration }} min @endif
                                @if ($session->reminder_minutes && $session->scheduled_at && ! $session->completed_at) · rappel {{ $session->reminder_minutes }} min avant @endif
                            </p>
                        </div>
                        @if ($v)
                            <a href="{{ route('dashboard.courses.show', $v->vimeo_link) }}"
                               class="shrink-0 inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold {{ $session->completed_at ? 'border border-gray-200 text-gray-700' : 'bg-[#3d7b74] text-white' }}">
                                {{ $session->completed_at ? 'Revoir' : 'Commencer' }}
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 rounded-2xl bg-gray-50 px-5 py-5">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">Rien de prévu aujourd'hui.</p>
                            <p class="text-sm text-gray-500 mt-1">Une séance de 10 à 20 minutes suffit pour garder le rythme.</p>
                        </div>
                        <button type="button" data-open-planner data-date="{{ \App\Models\PlannedSession::localNow()->format('Y-m-d') }}"
                                class="shrink-0 rounded-full px-5 py-2.5 text-sm font-bold bg-[#3d7b74] text-white">Planifier aujourd'hui</button>
                    </div>
                @endforelse
            </div>

            <div class="grid grid-cols-2 gap-4">
                @foreach ([
                    ['Planifiées ce mois', $stats['planned'], 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['Faites ce mois', $stats['done'], 'M5 13l4 4L19 7'],
                    ['À venir', $stats['upcoming'], 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['Semaines d\'affilée', $stats['streak'], 'M13 10V3L4 14h7v7l9-11h-7z'],
                ] as [$label, $value, $icon])
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5 flex flex-col justify-between">
                        <span class="w-9 h-9 rounded-xl bg-teal-50 flex items-center justify-center mb-4">
                            <svg class="w-4.5 h-4.5 w-5 h-5 text-teal-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                        </span>
                        <div>
                            <p class="text-3xl font-bold text-gray-900 leading-none">{{ $value }}</p>
                            <p class="text-xs font-semibold text-gray-500 mt-2">{{ $label }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ── Calendar + upcoming ── --}}
        <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
            <div class="xl:col-span-3 bg-white rounded-3xl border border-gray-100 shadow-sm p-4 sm:p-6">
                <div id="rp-calendar"></div>
                <div class="flex flex-wrap gap-4 mt-5 text-xs font-semibold text-gray-500">
                    <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full" style="background:#3d7b74"></span>Planifiée</span>
                    <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full" style="background:#c8a96a"></span>Faite</span>
                    <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full" style="background:#b5a597"></span>Manquée</span>
                    <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full border-2" style="border-color:#c8a96a"></span>Vidéo regardée</span>
                    <span class="ml-auto hidden sm:inline">Glissez une séance pour changer son jour.</span>
                </div>
            </div>

            <div class="flex flex-col gap-6">
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5">
                    <p class="rp-label mb-4">À venir</p>
                    @forelse ($next as $session)
                        <button type="button" class="w-full flex items-center gap-3 py-2.5 text-left {{ ! $loop->first ? 'border-t border-gray-100' : '' }}" data-open-event="p{{ $session->id }}">
                            <span class="shrink-0 w-12 text-center">
                                <span class="block text-[11px] font-bold uppercase text-gray-500">{{ $session->scheduled_on->locale('fr')->translatedFormat('D') }}</span>
                                <span class="block text-xl font-bold text-gray-900 leading-none">{{ $session->scheduled_on->format('j') }}</span>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-sm font-semibold text-gray-800 truncate">{{ $session->video?->title }}</span>
                                <span class="block text-xs text-gray-500">{{ $session->scheduled_at ? substr($session->scheduled_at, 0, 5) : 'Dans la journée' }}</span>
                            </span>
                        </button>
                    @empty
                        <p class="text-sm text-gray-500">Aucune séance prévue pour les prochains jours.</p>
                    @endforelse
                </div>

                <div class="rounded-3xl p-5 text-white" style="background:linear-gradient(135deg,#3d7b74,#2b5b55);">
                    <p class="text-xs font-bold uppercase tracking-widest text-white/70 mb-3">Vos rappels</p>
                    <p class="text-sm leading-relaxed">📩 Le matin du jour prévu, vers {{ \Carbon\Carbon::createFromFormat('H:i', config('planner.morning_at'))->format('G') }} h{{ \Carbon\Carbon::createFromFormat('H:i', config('planner.morning_at'))->format('i') === '00' ? '' : ' '.\Carbon\Carbon::createFromFormat('H:i', config('planner.morning_at'))->format('i') }}.</p>
                    <p class="text-sm leading-relaxed mt-2">⏰ {{ $defaultReminder ? $defaultReminder.' minutes avant l\'heure de la séance.' : 'Pas de rappel avant la séance.' }}</p>
                    <p class="text-xs text-white/70 mt-3">Pas de rappel si la vidéo est déjà regardée.</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══════════ Plan a session ══════════ --}}
<div id="rp-plan-modal" class="rp-modal" hidden>
    <div class="rp-modal__backdrop" data-close></div>
    <div class="rp-modal__panel bg-white" role="dialog" aria-modal="true" aria-labelledby="rp-plan-title">
        <div class="flex items-center justify-between px-6 pt-6 pb-4 border-b border-gray-100">
            <h2 id="rp-plan-title" class="text-lg font-bold text-gray-900">Planifier une séance</h2>
            <button type="button" class="w-9 h-9 rounded-xl text-gray-500 hover:bg-gray-100" data-close aria-label="Fermer">✕</button>
        </div>

        <form id="rp-plan-form" class="flex flex-col min-h-0 flex-1">
            <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-3 border-b border-gray-100">
                <label class="text-xs font-bold uppercase tracking-wider text-gray-500">Jour
                    <input type="date" name="date" required class="mt-1.5 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm text-gray-800 bg-white">
                </label>
                <label class="text-xs font-bold uppercase tracking-wider text-gray-500">Heure (facultatif)
                    <input type="time" name="time" value="18:00" class="mt-1.5 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm text-gray-800 bg-white">
                </label>
                <label class="text-xs font-bold uppercase tracking-wider text-gray-500">Rappel
                    <select name="reminder" class="mt-1.5 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm text-gray-800 bg-white">
                        @foreach ($reminderChoices as $minutes => $label)
                            <option value="{{ $minutes }}" @selected($minutes === $defaultReminder)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="px-6 pt-4">
                <input type="search" id="rp-video-search" placeholder="Rechercher une vidéo (titre, catégorie)…" autocomplete="off"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-800 bg-white">
            </div>
            <div id="rp-video-grid" class="px-6 py-4 grid grid-cols-1 sm:grid-cols-2 gap-3 overflow-y-auto flex-1 min-h-0"></div>

            <div class="flex items-center justify-between gap-3 px-6 py-4 border-t border-gray-100">
                <p id="rp-plan-choice" class="text-sm text-gray-500 truncate">Choisissez une vidéo.</p>
                <button type="submit" class="shrink-0 rounded-full px-6 py-3 text-sm font-bold bg-[#3d7b74] text-white disabled:opacity-40" disabled>Ajouter au programme</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════ Session details ══════════ --}}
<div id="rp-event-modal" class="rp-modal" hidden>
    <div class="rp-modal__backdrop" data-close></div>
    <div class="rp-modal__panel rp-modal__panel--sm bg-white" role="dialog" aria-modal="true">
        <div class="relative aspect-video bg-gray-100 rounded-t-3xl overflow-hidden">
            <img id="rp-ev-img" alt="" class="w-full h-full object-cover">
            <button type="button" class="absolute top-3 right-3 w-9 h-9 rounded-xl bg-black/50 text-white" data-close aria-label="Fermer">✕</button>
        </div>
        <div class="p-6">
            <p id="rp-ev-status" class="text-xs font-bold uppercase tracking-wider mb-2"></p>
            <h3 id="rp-ev-title" class="text-lg font-bold text-gray-900 leading-snug"></h3>
            <p id="rp-ev-date" class="text-sm text-gray-500 mt-1"></p>

            <div id="rp-ev-edit" class="grid grid-cols-2 gap-3 mt-5">
                <label class="text-xs font-bold uppercase tracking-wider text-gray-500">Heure
                    <input type="time" id="rp-ev-time" class="mt-1.5 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm text-gray-800 bg-white">
                </label>
                <label class="text-xs font-bold uppercase tracking-wider text-gray-500">Rappel
                    <select id="rp-ev-reminder" class="mt-1.5 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm text-gray-800 bg-white">
                        @foreach ($reminderChoices as $minutes => $label)
                            <option value="{{ $minutes }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="flex flex-wrap items-center gap-3 mt-6">
                <a id="rp-ev-watch" class="rounded-full px-5 py-2.5 text-sm font-bold bg-[#3d7b74] text-white">Regarder</a>
                <button type="button" id="rp-ev-save" class="rounded-full px-5 py-2.5 text-sm font-bold border border-gray-200 text-gray-800">Enregistrer</button>
                <button type="button" id="rp-ev-delete" class="ml-auto text-sm font-semibold text-red-600 hover:underline">Retirer du programme</button>
            </div>
        </div>
    </div>
</div>

<div id="rp-toast" class="rp-toast" role="status" aria-live="polite" hidden></div>

@push('js')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
(() => {
    const VIDEOS = @json($videos);
    const EVENTS = @json($events);
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const storeUrl = @json(route('dashboard.calendar.store'));
    const itemUrl = id => @json(route('dashboard.calendar.update', ['calendar' => '__ID__'])).replace('__ID__', id);
    const today = @json(\App\Models\PlannedSession::localNow()->format('Y-m-d'));
    const COLORS = { planned: '#3d7b74', done: '#c8a96a', missed: '#b5a597', history: 'transparent' };

    const api = (url, method, body) => fetch(url, {
        method, credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: body ? JSON.stringify(body) : undefined,
    }).then(r => { if (!r.ok) throw r; return r.json(); });

    const toast = msg => {
        const t = document.getElementById('rp-toast');
        t.textContent = msg; t.hidden = false;
        clearTimeout(t._h); t._h = setTimeout(() => t.hidden = true, 2600);
    };
    const esc = s => { const d = document.createElement('div'); d.textContent = s ?? ''; return d.innerHTML; };
    const longDate = (iso, time) => {
        const d = new Date(iso.substring(0, 10) + 'T00:00:00');
        const txt = d.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' });
        return txt.charAt(0).toUpperCase() + txt.slice(1) + (time ? ' à ' + time : '');
    };

    // ── Modals ──
    const open = el => { el.hidden = false; document.body.style.overflow = 'hidden'; };
    const close = el => { el.hidden = true; document.body.style.overflow = ''; };
    document.querySelectorAll('.rp-modal').forEach(m => m.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', () => close(m))));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') document.querySelectorAll('.rp-modal:not([hidden])').forEach(close); });

    // ── Plan a session ──
    const planModal = document.getElementById('rp-plan-modal');
    const form = document.getElementById('rp-plan-form');
    const grid = document.getElementById('rp-video-grid');
    const search = document.getElementById('rp-video-search');
    const choice = document.getElementById('rp-plan-choice');
    const submit = form.querySelector('[type=submit]');
    let picked = null;

    const norm = s => (s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
    function renderVideos() {
        const q = norm(search.value.trim());
        const list = VIDEOS.filter(v => !q || norm(v.title + ' ' + (v.category || '')).includes(q)).slice(0, 60);
        grid.innerHTML = list.map(v => `
            <button type="button" data-video="${v.id}" class="rp-pick flex gap-3 items-center text-left rounded-2xl border p-2 pr-3 ${picked === v.id ? 'is-picked' : 'border-gray-100'}">
                <span class="shrink-0 w-24 aspect-video rounded-lg overflow-hidden bg-gray-100">${v.image ? `<img src="${v.image}" alt="" loading="lazy" class="w-full h-full object-cover">` : ''}</span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-gray-900 leading-snug line-clamp-2">${esc(v.title)}</span>
                    <span class="block text-xs text-gray-500 mt-0.5 truncate">${v.duration ? esc(v.duration) + ' min · ' : ''}${esc(v.category || '')}</span>
                </span>
            </button>`).join('') || '<p class="text-sm text-gray-500">Aucune vidéo ne correspond.</p>';
    }
    grid.addEventListener('click', e => {
        const b = e.target.closest('[data-video]'); if (!b) return;
        picked = +b.dataset.video;
        const v = VIDEOS.find(x => x.id === picked);
        choice.textContent = v ? v.title : '';
        submit.disabled = false;
        renderVideos();
    });
    search.addEventListener('input', renderVideos);

    function openPlanner(date) {
        form.date.value = date || today;
        form.date.min = today;
        picked = null; submit.disabled = true; choice.textContent = 'Choisissez une vidéo.';
        search.value = ''; renderVideos(); open(planModal);
        setTimeout(() => search.focus(), 50);
    }
    document.querySelectorAll('[data-open-planner]').forEach(b => b.addEventListener('click', () => openPlanner(b.dataset.date)));

    form.addEventListener('submit', e => {
        e.preventDefault();
        if (!picked) return;
        submit.disabled = true;
        api(storeUrl, 'POST', { video: picked, date: form.date.value, time: form.time.value || null, reminder: form.reminder.value })
            .then(() => { sessionStorage.setItem('rp-toast', 'Séance ajoutée à votre programme'); location.reload(); })
            .catch(() => { submit.disabled = false; toast('Impossible d\'ajouter la séance. Vérifiez la date.'); });
    });

    // ── Session details ──
    const evModal = document.getElementById('rp-event-modal');
    let current = null;
    function openEvent(ev) {
        current = ev;
        const p = ev.extendedProps;
        document.getElementById('rp-ev-img').src = p.image || '';
        document.getElementById('rp-ev-title').textContent = ev.title;
        document.getElementById('rp-ev-date').textContent = longDate(ev.startStr, p.time);
        const status = { planned: ['Planifiée', '#3d7b74'], done: ['Faite ✓', '#a8873f'], missed: ['Pas encore faite', '#7a6558'], history: ['Vidéo regardée', '#a8873f'] }[p.kind];
        const st = document.getElementById('rp-ev-status'); st.textContent = status[0]; st.style.color = status[1];
        const isPlan = p.kind !== 'history';
        document.getElementById('rp-ev-edit').style.display = isPlan && p.kind !== 'done' ? '' : 'none';
        document.getElementById('rp-ev-save').style.display = isPlan && p.kind !== 'done' ? '' : 'none';
        document.getElementById('rp-ev-delete').style.display = isPlan ? '' : 'none';
        document.getElementById('rp-ev-time').value = p.time || '';
        document.getElementById('rp-ev-reminder').value = String(p.reminder ?? 0);
        const w = document.getElementById('rp-ev-watch');
        w.href = p.url || '#'; w.textContent = p.kind === 'done' || p.kind === 'history' ? 'Revoir' : 'Regarder';
        open(evModal);
    }
    document.getElementById('rp-ev-save').addEventListener('click', () => {
        if (!current) return;
        api(itemUrl(current.extendedProps.sessionId), 'PUT', {
            time: document.getElementById('rp-ev-time').value || null,
            reminder: document.getElementById('rp-ev-reminder').value,
        }).then(() => { sessionStorage.setItem('rp-toast', 'Séance mise à jour'); location.reload(); })
          .catch(() => toast('Enregistrement impossible.'));
    });
    document.getElementById('rp-ev-delete').addEventListener('click', () => {
        if (!current || !confirm('Retirer cette séance de votre programme ?')) return;
        api(itemUrl(current.extendedProps.sessionId), 'DELETE')
            .then(() => { current.remove(); close(evModal); toast('Séance retirée'); })
            .catch(() => toast('Suppression impossible.'));
    });

    // ── Calendar ──
    const isMobile = window.matchMedia('(max-width: 640px)').matches;
    const calendar = new FullCalendar.Calendar(document.getElementById('rp-calendar'), {
        locale: 'fr', firstDay: 1, height: 'auto', initialDate: today, nowIndicator: true,
        initialView: isMobile ? 'listWeek' : 'dayGridMonth',
        headerToolbar: { left: 'prev,next today', center: 'title', right: isMobile ? 'listWeek,dayGridMonth' : 'dayGridMonth,timeGridWeek,listMonth' },
        buttonText: { today: 'Aujourd\'hui', month: 'Mois', week: 'Semaine', list: 'Liste', listWeek: 'Semaine' },
        slotMinTime: '06:00:00', slotMaxTime: '23:00:00', allDayText: 'Journée',
        dayMaxEvents: 3, moreLinkText: n => '+' + n,
        events: EVENTS.map(e => ({ ...e, classNames: ['rp-ev', 'rp-ev--' + e.kind], backgroundColor: COLORS[e.kind], borderColor: e.kind === 'history' ? '#c8a96a' : COLORS[e.kind], startEditable: !!e.editable })),
        eventDisplay: 'block', editable: true, eventDurationEditable: false,
        dateClick: info => { if (info.dateStr.substring(0, 10) >= today) openPlanner(info.dateStr.substring(0, 10)); },
        eventClick: info => { info.jsEvent.preventDefault(); openEvent(info.event); },
        eventContent: arg => {
            const p = arg.event.extendedProps;
            const icon = p.kind === 'done' || p.kind === 'history' ? '✓ ' : '';
            const time = p.time && arg.view.type === 'dayGridMonth' ? `<b>${p.time}</b> ` : '';
            return { html: `<div class="rp-ev__inner">${p.image && arg.view.type.startsWith('list') ? `<img src="${p.image}" alt="">` : ''}<span>${icon}${time}${esc(arg.event.title)}</span></div>` };
        },
        eventDrop: info => {
            const newDate = info.event.startStr.substring(0, 10);
            if (newDate < today) { info.revert(); toast('Choisissez un jour à venir.'); return; }
            api(itemUrl(info.event.extendedProps.sessionId), 'PUT', { date: newDate })
                .then(() => toast('Séance déplacée au ' + longDate(newDate).toLowerCase()))
                .catch(() => { info.revert(); toast('Déplacement impossible.'); });
        },
    });
    calendar.render();

    document.querySelectorAll('[data-open-event]').forEach(b => b.addEventListener('click', () => {
        const ev = calendar.getEventById(b.dataset.openEvent); if (ev) openEvent(ev);
    }));

    const pending = sessionStorage.getItem('rp-toast');
    if (pending) { sessionStorage.removeItem('rp-toast'); toast(pending); }
})();
</script>
@endpush

@push('head')
<style>
    .rp-modal { position: fixed; inset: 0; z-index: 80; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .rp-modal[hidden] { display: none; }
    .rp-modal__backdrop { position: absolute; inset: 0; background: rgba(31, 21, 15, .55); backdrop-filter: blur(3px); }
    .rp-modal__panel { position: relative; width: 100%; max-width: 760px; max-height: min(88vh, 820px); display: flex; flex-direction: column; border-radius: 24px; box-shadow: 0 30px 80px rgba(0, 0, 0, .25); overflow: hidden; }
    .rp-modal__panel--sm { max-width: 440px; }
    .rp-pick { transition: border-color .15s, box-shadow .15s; }
    .rp-pick:hover { border-color: #90cdc5; }
    .rp-pick.is-picked { border-color: #3d7b74; box-shadow: 0 0 0 2px rgba(61, 123, 116, .25); }
    .rp-toast { position: fixed; left: 50%; bottom: 28px; transform: translateX(-50%); z-index: 90; background: #322218; color: #fff; padding: 12px 20px; border-radius: 999px; font: 600 14px var(--rp-body); box-shadow: 0 10px 30px rgba(0, 0, 0, .2); }
    .rp-toast[hidden] { display: none; }

    #rp-calendar { --fc-border-color: #ece4da; --fc-today-bg-color: rgba(90, 158, 150, .08); --fc-page-bg-color: transparent; --fc-neutral-bg-color: #fbf9f6; --fc-list-event-hover-bg-color: #f5f0eb; font-family: var(--rp-body); }
    #rp-calendar .fc-toolbar-title { font-family: var(--rp-display); font-size: 1.4rem; font-weight: 500; text-transform: capitalize; color: #322218; }
    #rp-calendar .fc-button { background: transparent; border: 1px solid #dfd6cb; color: #5c4a3e; border-radius: 999px; padding: 6px 14px; font-weight: 700; font-size: 13px; text-transform: capitalize; box-shadow: none !important; }
    #rp-calendar .fc-button:hover { background: #f5f0eb; }
    #rp-calendar .fc-button-active, #rp-calendar .fc-button-primary:not(:disabled).fc-button-active { background: #3d7b74; border-color: #3d7b74; color: #fff; }
    #rp-calendar .fc-button-group { gap: 6px; }
    #rp-calendar .fc-button-group > .fc-button { border-radius: 999px !important; }
    #rp-calendar .fc-col-header-cell-cushion { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #8f7d70; padding: 10px 4px; }
    #rp-calendar .fc-daygrid-day-number { font-size: 13px; font-weight: 600; color: #5c4a3e; padding: 8px 10px; }
    #rp-calendar .fc-day-today .fc-daygrid-day-number { background: #3d7b74; color: #fff; border-radius: 999px; min-width: 28px; text-align: center; margin: 4px; padding: 4px 8px; }
    #rp-calendar .fc-daygrid-day-frame { min-height: 104px; cursor: pointer; }
    #rp-calendar .fc-day-past .fc-daygrid-day-frame { cursor: default; }
    #rp-calendar .fc-scrollgrid { border-radius: 16px; overflow: hidden; }
    .rp-ev { border-radius: 8px !important; padding: 2px 6px !important; font-size: 12px; font-weight: 600; cursor: pointer; margin: 1px 4px !important; }
    .rp-ev .rp-ev__inner { display: flex; align-items: center; gap: 8px; overflow: hidden; color: #fff; white-space: nowrap; text-overflow: ellipsis; }
    .rp-ev .rp-ev__inner span { overflow: hidden; text-overflow: ellipsis; }
    .rp-ev--planned:not(.fc-list-event) { background: #3d7b74 !important; border-color: #3d7b74 !important; }
    .rp-ev--done:not(.fc-list-event) { background: #c8a96a !important; border-color: #c8a96a !important; }
    .rp-ev--missed:not(.fc-list-event) { background: #b5a597 !important; border-color: #b5a597 !important; }
    .rp-ev--history .rp-ev__inner { color: #8a6d33; }
    .rp-ev--missed .rp-ev__inner span { text-decoration: line-through; opacity: .85; }
    .fc-list .rp-ev .rp-ev__inner { color: #322218; white-space: normal; }
    .fc-list .rp-ev__inner img { width: 64px; aspect-ratio: 16/9; object-fit: cover; border-radius: 8px; }
    .fc-list .fc-list-event-dot { border-color: #3d7b74; }

    html.rp-dark #rp-calendar { --fc-border-color: #3b2f27; --fc-neutral-bg-color: #2b211b; --fc-list-event-hover-bg-color: #2b211b; }
    html.rp-dark #rp-calendar .fc-toolbar-title, html.rp-dark #rp-calendar .fc-daygrid-day-number, html.rp-dark .fc-list .rp-ev .rp-ev__inner { color: #f3ece5; }
    html.rp-dark #rp-calendar .fc-button { border-color: #3b2f27; color: #f3ece5; }
    html.rp-dark #rp-calendar .fc-button:hover { background: #2b211b; }
    html.rp-dark #rp-calendar .fc-list-day-cushion { background: #2b211b; }
    html.rp-dark .rp-modal__panel { background: #211914 !important; }
</style>
@endpush
</x-layouts.client>
