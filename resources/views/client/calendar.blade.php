<x-layouts.client title_page="Espace client | Mon planning">

    <div class="min-h-screen pb-40" style="background:#f5f0eb;">
        <div class="mx-auto max-w-7xl px-6 xl:px-0 pt-28 pb-20">

            {{-- ── Header ── --}}
            <div class="mb-8">
                <p class="rp-label mb-2">Organisation</p>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Mon planning</h1>
                <p class="text-sm text-gray-500 leading-relaxed max-w-xl">
                    Planifiez vos séances, glissez-déposez pour les déplacer et suivez votre progression semaine après semaine.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">

                {{-- ── Sidebar ── --}}
                <div class="flex flex-col gap-2">

                    {{-- Add button --}}
                    <button data-bs-toggle="modal" data-bs-target="#CreateEvent"
                            class="rp-btn rp-btn--teal rp-btn--full w-full">
                        <span class="rp-btn__main">Planifier une séance</span>
                        <span class="rp-btn__sub">Ajouter une vidéo au calendrier</span>
                    </button>

                    {{-- Legend --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-3 py-3">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Légende</p>
                        <ul class="flex flex-col gap-3">
                            <li class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full bg-teal-500 shrink-0"></span>
                                <span class="text-xs font-semibold text-gray-600">Séance vue</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full bg-gray-400 shrink-0"></span>
                                <span class="text-xs font-semibold text-gray-600">Séance planifiée</span>
                            </li>
                        </ul>
                        <div class="mt-4 pt-4 border-t border-dashed border-gray-100">
                            <div class="flex items-start gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-teal-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-xs text-gray-400 leading-relaxed">
                                    Glissez-déposez une séance pour la déplacer vers une autre date.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-3 py-4">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Ce mois-ci</p>
                        <ul class="flex flex-col gap-2">
                            <li class="flex items-center gap-1">
                                <span class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold">Planifiées</p>
                                    <p class="text-sm font-bold text-gray-800">{{ collect($user_video)->count() }}</p>
                                </div>
                            </li>
                            <li class="flex items-center gap-1">
                                <span class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold">Vues</p>
                                    <p class="text-sm font-bold text-gray-800">{{ collect($user_video)->where('seen', true)->count() }}</p>
                                </div>
                            </li>
                            <li class="flex items-center gap-1">
                                <span class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold">À venir</p>
                                    <p class="text-sm font-bold text-gray-800">{{ collect($user_video)->where('seen', false)->count() }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    {{-- Tip --}}
                    <div class="bg-teal-600 rounded-2xl px-5 py-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-teal-200 mb-2">Conseil</p>
                        <p class="text-sm font-semibold text-white leading-relaxed">
                            Pratiquez 2 à 3 fois par semaine pour des résultats durables et progressifs.
                        </p>
                    </div>

                </div>

                {{-- ── Calendar ── --}}
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 md:p-6">
                        <div id="calendar"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ── Add event modal ── --}}
    <div class="modal fade" id="CreateEvent" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-2xl border border-gray-100 shadow-xl overflow-hidden">
                <div class="px-6 pt-6 pb-4 border-b border-gray-100">
                    <h5 class="text-base font-bold text-gray-900">Planifier une séance</h5>
                    <p class="text-xs text-gray-400 mt-0.5">Choisissez une vidéo et une date</p>
                </div>
                <form action="{{ route('dashboard.calendar.store') }}" method="post">
                    @csrf
                    <div class="px-6 py-5 flex flex-col gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                                Vidéo à planifier
                            </label>
                            <select name="video" id="choices-multiple-remove-button"
                                    class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                           text-gray-700 bg-white focus:outline-none focus:ring-2
                                           focus:ring-teal-400 focus:border-transparent transition-colors duration-150">
                                <option value="">Sélectionner une vidéo…</option>
                            </select>
                            @error('type')
                            <p class="mt-1.5 text-xs font-semibold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                                Date de la séance
                            </label>
                            <input type="date" name="date" id="Start-date"
                                   class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                          text-gray-700 bg-white focus:outline-none focus:ring-2
                                          focus:ring-teal-400 focus:border-transparent transition-colors duration-150"/>
                        </div>
                    </div>
                    <div class="px-6 pb-6 flex items-center justify-end gap-3">
                        <button type="button" data-bs-dismiss="modal"
                                class="px-5 py-2.5 text-xs font-bold text-gray-600 bg-gray-100
                                       hover:bg-gray-200 rounded-xl transition-colors duration-150">
                            Annuler
                        </button>
                        <button type="submit" class="rp-btn rp-btn--teal">
                            <span class="rp-btn__main">Ajouter au planning</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Event detail modal ── --}}
    <div class="modal fade" id="EventInfo" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-2xl border border-gray-100 shadow-xl overflow-hidden">

                <div class="px-6 pt-6 pb-4 border-b border-gray-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h5 class="text-base font-bold text-gray-900" id="modal_video_title"></h5>
                            <p class="text-xs text-gray-400 mt-0.5" id="modal_video_date"></p>
                        </div>
                        <span id="modal_seen_badge"></span>
                    </div>
                </div>

                <div class="px-6 py-5 flex flex-col gap-4">

                    {{-- Video info --}}
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-teal-50 border border-teal-100">
                        <span class="w-8 h-8 rounded-xl bg-teal-600 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-teal-500 mb-0.5">Séance</p>
                            <p class="text-sm font-bold text-teal-800 leading-snug" id="modal_video_name"></p>
                        </div>
                    </div>

                    {{-- Date info --}}
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="w-8 h-8 rounded-xl bg-gray-200 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Date</p>
                            <p class="text-sm font-bold text-gray-800" id="modal_date_display"></p>
                        </div>
                    </div>

                    {{-- Drag hint --}}
                    <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-amber-50 border border-amber-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-xs text-amber-600 font-semibold">
                            Glissez-déposez l'événement pour changer la date.
                        </p>
                    </div>

                </div>

                <div class="px-6 pb-6 flex items-center justify-between gap-3">
                    {{-- Delete --}}
                    <form id="deleteEventForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Supprimer cette séance du planning ?')"
                                class="flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold
                                       text-red-500 bg-red-50 hover:bg-red-100 border border-red-100
                                       rounded-xl transition-colors duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Supprimer
                        </button>
                    </form>

                    <button type="button" data-bs-dismiss="modal"
                            class="px-5 py-2.5 text-xs font-bold text-gray-600 bg-gray-100
                                   hover:bg-gray-200 rounded-xl transition-colors duration-150">
                        Fermer
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- ── Drag confirm modal ── --}}
    <div class="modal fade" id="DragConfirm" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-2xl border border-gray-100 shadow-xl overflow-hidden">
                <div class="px-6 pt-6 pb-4 border-b border-gray-100">
                    <h5 class="text-base font-bold text-gray-900">Déplacer la séance ?</h5>
                    <p class="text-xs text-gray-400 mt-0.5">Confirmez le changement de date</p>
                </div>
                <div class="px-6 py-5">
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-teal-50 border border-teal-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm font-semibold text-teal-800" id="drag_confirm_text"></p>
                    </div>
                </div>
                <div class="px-6 pb-6 flex items-center justify-end gap-3">
                    <button type="button" id="drag_cancel"
                            class="px-5 py-2.5 text-xs font-bold text-gray-600 bg-gray-100
                                   hover:bg-gray-200 rounded-xl transition-colors duration-150">
                        Annuler
                    </button>
                    <button type="button" id="drag_confirm"
                            class="rp-btn rp-btn--teal">
                        <span class="rp-btn__main">Confirmer</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script src="{{ asset('assets/admin/js/plugins/choices.min.js') }}"></script>
        <link href="{{ asset('assets/admin/css/soft-ui-dashboard.css?v=1.0.8') }}" rel="stylesheet"/>
        <script src="{{ asset('assets/admin/js/plugins/fullcalendar.min.js') }}"></script>
        <script src="{{ asset('clients/assets/js/locales-all.js') }}"></script>

        <style>
            .fc { font-family: inherit; }
            .fc .fc-button {
                background: #0d9488 !important; border-color: #0d9488 !important;
                border-radius: 0.75rem !important; font-size: 0.75rem !important;
                font-weight: 700 !important; padding: 0.4rem 0.85rem !important; box-shadow: none !important;
            }
            .fc .fc-button:hover   { background: #0f766e !important; border-color: #0f766e !important; }
            .fc .fc-button-active  { background: #0f766e !important; border-color: #0f766e !important; }
            .fc .fc-toolbar-title  { font-size: 1rem !important; font-weight: 700 !important; color: #111827; }
            .fc .fc-col-header-cell-cushion { font-size: 0.7rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing:.05em; }
            .fc .fc-daygrid-day-number { font-size: 0.8rem; font-weight: 600; color: #374151; }
            .fc .fc-daygrid-day.fc-day-today { background: #f0fdf9 !important; }
            .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number { color: #0d9488; font-weight: 800; }
            .fc-event { border-radius: 0.5rem !important; border: none !important; font-size: 0.7rem !important; font-weight: 600 !important; padding: 2px 6px !important; cursor: grab !important; }
            .fc-event:active { cursor: grabbing !important; }
            .bg-gradient-success { background: #0d9488 !important; }
            .bg-secondary         { background: #9ca3af !important; }
            .fc .fc-highlight     { background: #ccfbf1 !important; }
            @media (max-width: 767px) {
                .fc .fc-toolbar.fc-header-toolbar { display: block; text-align: center; }
                .fc-header-toolbar .fc-toolbar-chunk { display: block; margin-bottom: 8px; }
            }
        </style>

        <script>
            // Choices.js
            if (document.getElementById('choices-multiple-remove-button')) {
                const el = document.getElementById('choices-multiple-remove-button');
                const choices = new Choices(el, { removeItemButton: false, searchEnabled: true, shouldSort: false });
                choices.setChoices(
                    [
                            @foreach($videos as $video)
                        { value: '{{ $video->id }}', label: '{{ addslashes($video->title) }}', disabled: false },
                        @endforeach
                    ],
                    'value', 'label', false
                );
            }

            document.addEventListener('livewire:init', function () {
                var videos     = @json($user_video);
                var csrfToken  = '{{ csrf_token() }}';
                var updateUrl  = '{{ route("dashboard.calendar.update", ["calendar" => "__ID__"]) }}';
                var deleteUrl  = '{{ route("dashboard.calendar.destroy", ["calendar" => "__ID__"]) }}';

                var pendingRevert = null;
                var pendingEvent  = null;
                var pendingNewDate = null;

                // Format date for display
                function formatDate(dateStr) {
                    const d = new Date(dateStr);
                    return d.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                }

                var events = videos.map(function (v) {
                    return {
                        id:        v.id,
                        title:     v.video_name,
                        start:     v.date,
                        seen:      v.seen,
                        className: v.seen ? 'bg-gradient-success' : 'bg-secondary'
                    };
                });

                var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                    contentHeight:      'auto',
                    initialView:        'dayGridMonth',
                    locale:             'fr',
                    headerToolbar: {
                        left:   'prev,next today',
                        center: 'title',
                        right:  'dayGridMonth,timeGridWeek,listMonth'
                    },
                    selectable:         true,
                    editable:           true,         // enables drag & drop
                    eventStartEditable: true,
                    eventDurationEditable: false,
                    initialDate:        '{{ now()->format("Y-m-d") }}',
                    events:             events,

                    // ── Click empty date → open add modal ──
                    select: function (info) {
                        $('#CreateEvent').modal('show');
                        $('#Start-date').val(info.startStr);
                    },

                    // ── Click event → open detail modal ──
                    eventClick: function (info) {
                        var ev   = info.event;
                        var id   = ev.id;
                        var date = ev.startStr;
                        var seen = ev.extendedProps.seen;

                        document.getElementById('modal_video_title').textContent = ev.title;
                        document.getElementById('modal_video_name').textContent  = ev.title;
                        document.getElementById('modal_video_date').textContent  = formatDate(date);
                        document.getElementById('modal_date_display').textContent = formatDate(date);

                        // Seen badge
                        var badge = document.getElementById('modal_seen_badge');
                        if (seen) {
                            badge.innerHTML = '<span class="flex items-center gap-1 text-xs font-bold bg-teal-50 border border-teal-100 text-teal-700 px-2.5 py-1 rounded-full">✓ Vue</span>';
                        } else {
                            badge.innerHTML = '<span class="flex items-center gap-1 text-xs font-bold bg-gray-100 border border-gray-200 text-gray-500 px-2.5 py-1 rounded-full">En attente</span>';
                        }

                        // Delete form action
                        var delUrl = deleteUrl.replace('__ID__', id);
                        document.getElementById('deleteEventForm').action = delUrl;

                        $('#EventInfo').modal('show');
                    },

                    // ── Drag & drop → confirm modal ──
                    eventDrop: function (info) {
                        pendingRevert   = info.revert;
                        pendingEvent    = info.event;
                        pendingNewDate  = info.event.startStr;

                        document.getElementById('drag_confirm_text').textContent =
                            '"' + info.event.title + '" déplacée au ' + formatDate(pendingNewDate);

                        $('#DragConfirm').modal('show');
                    },
                });

                calendar.render();

                // ── Drag confirm: OK ──
                document.getElementById('drag_confirm').addEventListener('click', function () {
                    if (!pendingEvent) return;

                    var url = updateUrl.replace('__ID__', pendingEvent.id);
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-HTTP-Method-Override': 'PUT'
                        },
                        body: JSON.stringify({ date: pendingNewDate })
                    }).then(function (res) {
                        if (!res.ok) { pendingRevert(); }
                    }).catch(function () {
                        pendingRevert();
                    });

                    $('#DragConfirm').modal('hide');
                    pendingRevert  = null;
                    pendingEvent   = null;
                    pendingNewDate = null;
                });

                // ── Drag confirm: Cancel → revert ──
                document.getElementById('drag_cancel').addEventListener('click', function () {
                    if (pendingRevert) pendingRevert();
                    $('#DragConfirm').modal('hide');
                    pendingRevert  = null;
                    pendingEvent   = null;
                    pendingNewDate = null;
                });
            });
        </script>

        <script src="{{ asset('assets/admin/js/soft-ui-dashboard.min.js?v=1.0.4') }}"></script>
        <script src="{{ asset('clients/assets/js/core/jquery.min.js') }}"></script>
        <script src="{{ asset('clients/assets/js/core/popper.min.js') }}"></script>
        <script src="{{ asset('clients/assets/js/core/bootstrap.bundle.min.js') }}"></script>
    @endpush

</x-layouts.client>
