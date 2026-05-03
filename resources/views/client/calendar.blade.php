<x-layouts.client title_page="Espace client | Mon planning">

    <div class="min-h-screen pb-40">
        <div class="mx-auto  px-6 xl:px-8 pt-12 pb-24">

            {{-- ══════════════════════════════════════════════
                 HEADER
            ══════════════════════════════════════════════ --}}
            <div class="mb-12 flex flex-col justify-start gap-2">
                <h3 class="rp-heading rp-heading--sm">
                    Mon planning
                </h3>
                <p class="rp-body-text ">
                    Planifiez vos séances, glissez-déposez pour les déplacer et suivez votre progression semaine après semaine.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">

                {{-- ══════════════════════════════════════════════
                     SIDEBAR
                ══════════════════════════════════════════════ --}}
                <div class="flex flex-col gap-6">

                    {{-- Add button --}}
                    <button id="btn-open-create" class="rp-btn rp-btn--teal rp-btn--full w-full">
                        <span class="rp-btn__main">Planifier une séance</span>
                        <span class="rp-btn__sub">Ajouter une vidéo au calendrier</span>
                    </button>

                    {{-- Stats --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                        <p class="rp-label mb-6">Ce mois-ci</p>
                        <ul class="flex flex-col gap-5">
                            <li class="flex items-center gap-4">
                                <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Planifiées</p>
                                    <p class="text-xl font-bold text-gray-800">{{ collect($user_video)->count() }}</p>
                                </div>
                            </li>
                            <li class="h-px bg-gray-100"></li>
                            <li class="flex items-center gap-4">
                                <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Vues</p>
                                    <p class="text-xl font-bold text-gray-800">{{ collect($user_video)->where('seen', true)->count() }}</p>
                                </div>
                            </li>
                            <li class="h-px bg-gray-100"></li>
                            <li class="flex items-center gap-4">
                                <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">À venir</p>
                                    <p class="text-xl font-bold text-gray-800">{{ collect($user_video)->where('seen', false)->count() }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    {{-- Legend --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                        <p class="rp-label mb-5">Légende</p>
                        <ul class="flex flex-col gap-4">
                            <li class="flex items-center gap-4">
                                <span class="w-3 h-3 rounded-full bg-teal-500 shrink-0"></span>
                                <span class="text-sm font-semibold text-gray-600">Séance vue</span>
                            </li>
                            <li class="flex items-center gap-4">
                                <span class="w-3 h-3 rounded-full bg-gray-400 shrink-0"></span>
                                <span class="text-sm font-semibold text-gray-600">Séance planifiée</span>
                            </li>
                        </ul>
                        <div class="mt-5 pt-5 border-t border-dashed border-gray-100">
                            <div class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-xs text-gray-400 leading-relaxed">
                                    Glissez-déposez une séance pour la déplacer vers une autre date.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Tip --}}
                    <div class="bg-teal-600 rounded-2xl px-6 py-7">
                        <p class="text-xs font-bold uppercase tracking-widest text-teal-200 mb-3">Conseil</p>
                        <div class="rp-rule rp-rule--teal mb-4"></div>
                        <p class="text-sm font-semibold text-white leading-relaxed">
                            Pratiquez 2 à 3 fois par semaine pour des résultats durables et progressifs.
                        </p>
                    </div>

                </div>

                {{-- ══════════════════════════════════════════════
                     CALENDAR
                ══════════════════════════════════════════════ --}}
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
                        <div id="calendar"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         MODALS — cloned into <body> to avoid z-index issues
    ══════════════════════════════════════════════ --}}

    {{-- ── Add event modal ── --}}
    <template id="tpl-create-event">
        <div id="CreateEvent" style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;">
            <div id="CreateEvent-backdrop" style="position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:0;backdrop-filter:blur(2px);"></div>
            <div style="position:relative;z-index:1;width:100%;max-width:580px;margin:1.5rem;
                        background:#fff;border-radius:1.25rem;border:1px solid #f3f4f6;
                        box-shadow:0 25px 60px rgba(0,0,0,0.15);overflow:hidden;">

                <div style="padding:2rem 2rem 1.25rem;border-bottom:1px solid #f3f4f6;">
                    <p class="rp-label mb-2">Calendrier</p>
                    <h5 class="text-xl font-bold text-gray-900">Planifier une séance</h5>
                    <p class="text-sm text-gray-400 mt-1">Choisissez une vidéo et une date</p>
                </div>

                <form action="{{ route('dashboard.calendar.store') }}" method="post">
                    @csrf
                    <div style="padding:1.75rem 2rem;display:flex;flex-direction:column;gap:1.5rem;">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">
                                Vidéo à planifier
                            </label>
                            <select name="video" id="choices-video-select"
                                    class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                           text-gray-700 bg-white focus:outline-none focus:ring-2
                                           focus:ring-teal-400 focus:border-transparent transition-colors duration-150">
                                <option value="">Sélectionner une vidéo…</option>
                                @foreach($videos as $video)
                                    <option value="{{ $video->id }}">{{ $video->title }}</option>
                                @endforeach
                            </select>
                            @error('video')
                            <p class="mt-2 text-xs font-semibold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">
                                Date de la séance
                            </label>
                            <input type="date" name="date" id="Start-date"
                                   class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                          text-gray-700 bg-white focus:outline-none focus:ring-2
                                          focus:ring-teal-400 focus:border-transparent transition-colors duration-150"/>
                            @error('date')
                            <p class="mt-2 text-xs font-semibold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div style="padding:0 2rem 2rem;display:flex;align-items:center;justify-content:flex-end;gap:0.75rem;">
                        <button type="button" data-close="CreateEvent"
                                class="px-5 py-2.5 text-sm font-bold text-gray-600 bg-gray-100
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
    </template>

    {{-- ── Event detail modal ── --}}
    <template id="tpl-event-info">
        <div id="EventInfo" style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;">
            <div id="EventInfo-backdrop" style="position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:0;backdrop-filter:blur(2px);"></div>
            <div style="position:relative;z-index:1;width:100%;max-width:580px;margin:1.5rem;
                        background:#fff;border-radius:1.25rem;border:1px solid #f3f4f6;
                        box-shadow:0 25px 60px rgba(0,0,0,0.15);overflow:hidden;">

                <div style="padding:2rem 2rem 1.25rem;border-bottom:1px solid #f3f4f6;">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;">
                        <div>
                            <p class="rp-label mb-2">Détail de la séance</p>
                            <h5 class="text-xl font-bold text-gray-900" id="modal_video_title"></h5>
                            <p class="text-sm text-gray-400 mt-1" id="modal_video_date"></p>
                        </div>
                        <span id="modal_seen_badge" style="margin-top:0.25rem;"></span>
                    </div>
                </div>

                <div style="padding:1.75rem 2rem;display:flex;flex-direction:column;gap:1rem;">

                    <div style="display:flex;align-items:flex-start;gap:1rem;padding:1rem;border-radius:0.875rem;background:#f0fdfa;border:1px solid #99f6e4;">
                        <span style="width:2.5rem;height:2.5rem;border-radius:0.75rem;background:#0d9488;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:1.1rem;height:1.1rem;color:#fff;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-teal-500 mb-1">Séance</p>
                            <p class="text-sm font-bold text-teal-800 leading-snug" id="modal_video_name"></p>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:1rem;padding:1rem;border-radius:0.875rem;background:#f9fafb;border:1px solid #f3f4f6;">
                        <span style="width:2.5rem;height:2.5rem;border-radius:0.75rem;background:#e5e7eb;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:1.1rem;height:1.1rem;color:#6b7280;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Date</p>
                            <p class="text-sm font-bold text-gray-800" id="modal_date_display"></p>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:0.75rem;padding:0.875rem 1rem;border-radius:0.875rem;background:#fffbeb;border:1px solid #fde68a;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:1rem;height:1rem;color:#d97706;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-xs text-amber-700 font-semibold">
                            Glissez-déposez l'événement sur le calendrier pour changer la date.
                        </p>
                    </div>

                </div>

                <div style="padding:0 2rem 2rem;display:flex;align-items:center;justify-content:space-between;gap:0.75rem;">
                    <form id="deleteEventForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Supprimer cette séance du planning ?')"
                                class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold
                                       text-red-500 bg-red-50 hover:bg-red-100 border border-red-100
                                       rounded-xl transition-colors duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Supprimer
                        </button>
                    </form>
                    <button type="button" data-close="EventInfo"
                            class="px-5 py-2.5 text-sm font-bold text-gray-600 bg-gray-100
                                   hover:bg-gray-200 rounded-xl transition-colors duration-150">
                        Fermer
                    </button>
                </div>

            </div>
        </div>
    </template>

    {{-- ── Drag confirm modal ── --}}
    <template id="tpl-drag-confirm">
        <div id="DragConfirm" style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;">
            <div id="DragConfirm-backdrop" style="position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:0;backdrop-filter:blur(2px);"></div>
            <div style="position:relative;z-index:1;width:100%;max-width:500px;margin:1.5rem;
                        background:#fff;border-radius:1.25rem;border:1px solid #f3f4f6;
                        box-shadow:0 25px 60px rgba(0,0,0,0.15);overflow:hidden;">

                <div style="padding:2rem 2rem 1.25rem;border-bottom:1px solid #f3f4f6;">
                    <p class="rp-label mb-2">Calendrier</p>
                    <h5 class="text-xl font-bold text-gray-900">Déplacer la séance ?</h5>
                    <p class="text-sm text-gray-400 mt-1">Confirmez le changement de date</p>
                </div>

                <div style="padding:1.75rem 2rem;">
                    <div style="display:flex;align-items:center;gap:1rem;padding:1rem;border-radius:0.875rem;background:#f0fdfa;border:1px solid #99f6e4;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:1.25rem;height:1.25rem;color:#0d9488;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm font-semibold text-teal-800" id="drag_confirm_text"></p>
                    </div>
                </div>

                <div style="padding:0 2rem 2rem;display:flex;align-items:center;justify-content:flex-end;gap:0.75rem;">
                    <button type="button" id="drag_cancel"
                            class="px-5 py-2.5 text-sm font-bold text-gray-600 bg-gray-100
                                   hover:bg-gray-200 rounded-xl transition-colors duration-150">
                        Annuler
                    </button>
                    <button type="button" id="drag_confirm_btn" class="rp-btn rp-btn--teal">
                        <span class="rp-btn__main">Confirmer</span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    @push('scripts')

        {{-- ── Libraries ── --}}
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/choices.js@10.2.0/public/assets/scripts/choices.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js@10.2.0/public/assets/styles/choices.min.css" />

        <style>
            /* ════════════════════════════════
               FullCalendar — spacing & style
            ════════════════════════════════ */
            .fc {
                font-family: inherit;
                position: relative;
                z-index: 1;
            }

            /* Toolbar */
            .fc .fc-toolbar.fc-header-toolbar {
                margin-bottom: 1.75rem !important;
                gap: 0.75rem;
            }
            .fc .fc-toolbar-title {
                font-size: 1.125rem !important;
                font-weight: 800 !important;
                color: #111827;
                letter-spacing: -0.01em;
            }

            /* Buttons */
            .fc .fc-button {
                background: #0d9488 !important;
                border-color: #0d9488 !important;
                border-radius: 0.625rem !important;
                font-size: 0.75rem !important;
                font-weight: 700 !important;
                padding: 0.5rem 1rem !important;
                box-shadow: none !important;
                letter-spacing: 0.02em;
                transition: background 0.15s ease !important;
            }
            .fc .fc-button:hover       { background: #0f766e !important; border-color: #0f766e !important; }
            .fc .fc-button-active,
            .fc .fc-button:focus       { background: #0f766e !important; border-color: #0f766e !important; box-shadow: none !important; outline: none !important; }
            .fc .fc-button-group       { gap: 0.25rem; }

            /* Column headers */
            .fc .fc-col-header-cell {
                padding: 0.75rem 0 !important;
                border-color: #f3f4f6 !important;
            }
            .fc .fc-col-header-cell-cushion {
                font-size: 0.7rem;
                font-weight: 700;
                color: #9ca3af;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                text-decoration: none !important;
            }

            /* Day cells */
            .fc .fc-daygrid-day {
                border-color: #f3f4f6 !important;
            }
            .fc .fc-daygrid-day-frame {
                padding: 0.5rem !important;
                min-height: 5.5rem !important;
            }
            .fc .fc-daygrid-day-number {
                font-size: 0.8rem;
                font-weight: 600;
                color: #6b7280;
                text-decoration: none !important;
                padding: 0 !important;
                line-height: 1;
            }

            /* Today */
            .fc .fc-daygrid-day.fc-day-today {
                background: #f0fdf9 !important;
            }
            .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
                color: #0d9488;
                font-weight: 800;
                background: #ccfbf1;
                border-radius: 50%;
                width: 1.6rem;
                height: 1.6rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Events */
            .fc-event {
                border-radius: 0.5rem !important;
                border: none !important;
                font-size: 0.72rem !important;
                font-weight: 600 !important;
                padding: 3px 8px !important;
                cursor: grab !important;
                margin-bottom: 2px !important;
            }
            .fc-event:active { cursor: grabbing !important; }
            .fc-event .fc-event-title { font-weight: 600 !important; }

            .bg-gradient-success { background: #0d9488 !important; }
            .bg-secondary         { background: #9ca3af !important; }

            /* Drag highlight */
            .fc .fc-highlight { background: #ccfbf1 !important; }

            /* Popover */
            .fc .fc-popover {
                z-index: 100 !important;
                border-radius: 0.875rem !important;
                border: 1px solid #f3f4f6 !important;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
            }
            .fc .fc-popover-header {
                background: #f9fafb !important;
                border-radius: 0.875rem 0.875rem 0 0 !important;
                padding: 0.75rem 1rem !important;
                font-size: 0.75rem !important;
                font-weight: 700 !important;
                color: #374151 !important;
            }

            /* List view */
            .fc .fc-list-event-title a { text-decoration: none !important; color: inherit !important; font-weight: 600; }
            .fc .fc-list-day-cushion    { background: #f9fafb !important; padding: 0.75rem 1rem !important; }
            .fc .fc-list-table td       { padding: 0.75rem 1rem !important; }

            /* Responsive */
            @media (max-width: 767px) {
                .fc .fc-toolbar.fc-header-toolbar {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 0.5rem;
                }
                .fc .fc-toolbar-chunk {
                    display: flex;
                    align-items: center;
                }
                .fc .fc-daygrid-day-frame { min-height: 4rem !important; }
            }

            /* ════════════════════════════════
               Modal scroll lock
            ════════════════════════════════ */
            body.modal-open { overflow: hidden; }

            /* ════════════════════════════════
               Choices.js
            ════════════════════════════════ */
            .choices__inner {
                border-radius: 0.75rem !important;
                border-color: #e5e7eb !important;
                font-size: 0.875rem !important;
                padding: 0.6rem 1rem !important;
                background: #fff !important;
                min-height: unset !important;
            }
            .choices__list--dropdown {
                border-radius: 0.75rem !important;
                border-color: #e5e7eb !important;
                box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important;
                margin-top: 0.25rem !important;
            }
            .choices__list--dropdown .choices__item--selectable.is-highlighted {
                background: #0d9488 !important;
            }
            .choices[data-type*=select-one] .choices__inner { padding-bottom: 0.6rem !important; }

            /* ════════════════════════════════
               rp-rule teal variant
            ════════════════════════════════ */
            .rp-rule--teal {
                border-color: rgba(255,255,255,0.2) !important;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                /* ═══════════════════════════════════════
                   MODAL ENGINE
                ═══════════════════════════════════════ */
                const _modalInstances = {};
                const _tplMap = {
                    CreateEvent: 'tpl-create-event',
                    EventInfo:   'tpl-event-info',
                    DragConfirm: 'tpl-drag-confirm',
                };

                function modalShow(id) {
                    if (!_modalInstances[id]) {
                        const template = document.getElementById(_tplMap[id]);
                        if (!template) return;
                        document.body.appendChild(template.content.cloneNode(true));
                        _modalInstances[id] = document.getElementById(id);

                        const backdrop = document.getElementById(id + '-backdrop');
                        if (backdrop) backdrop.addEventListener('click', () => modalHide(id));

                        _modalInstances[id].querySelectorAll('[data-close]').forEach(btn => {
                            btn.addEventListener('click', () => modalHide(btn.dataset.close));
                        });
                    }
                    _modalInstances[id].style.display = 'flex';
                    document.body.classList.add('modal-open');
                }

                function modalHide(id) {
                    const el = _modalInstances[id];
                    if (el) el.style.display = 'none';
                    const anyOpen = Object.values(_modalInstances).some(m => m && m.style.display === 'flex');
                    if (!anyOpen) document.body.classList.remove('modal-open');
                }

                /* ═══════════════════════════════════════
                   CHOICES.JS  (lazy init after clone)
                ═══════════════════════════════════════ */
                let choicesInstance = null;
                function initChoices() {
                    if (choicesInstance) return;
                    const el = document.getElementById('choices-video-select');
                    if (!el) return;
                    choicesInstance = new Choices(el, {
                        removeItemButton: false,
                        searchEnabled: true,
                        shouldSort: false,
                        placeholder: true,
                        placeholderValue: 'Sélectionner une vidéo…',
                    });
                }

                /* ═══════════════════════════════════════
                   OPEN CREATE MODAL
                ═══════════════════════════════════════ */
                document.getElementById('btn-open-create').addEventListener('click', function () {
                    modalShow('CreateEvent');
                    initChoices();
                });

                /* ═══════════════════════════════════════
                   FULLCALENDAR
                ═══════════════════════════════════════ */
                const videos     = @json($user_video);
                const csrfToken  = '{{ csrf_token() }}';
                const updateUrl  = '{{ route("dashboard.calendar.update", ["calendar" => "__ID__"]) }}';
                const deleteUrl  = '{{ route("dashboard.calendar.destroy", ["calendar" => "__ID__"]) }}';

                let pendingRevert  = null;
                let pendingEvent   = null;
                let pendingNewDate = null;

                function formatDate(dateStr) {
                    const d = new Date(dateStr + 'T00:00:00');
                    return d.toLocaleDateString('fr-FR', {
                        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
                    });
                }

                const events = videos.map(v => ({
                    id:        v.id,
                    title:     v.video_name,
                    start:     v.date,
                    seen:      v.seen,
                    className: v.seen ? 'bg-gradient-success' : 'bg-secondary',
                }));

                const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                    contentHeight:         'auto',
                    initialView:           'dayGridMonth',
                    locale:                'fr',
                    headerToolbar: {
                        left:   'prev,next today',
                        center: 'title',
                        right:  'dayGridMonth,timeGridWeek,listMonth',
                    },
                    buttonText: {
                        today:     'Aujourd\'hui',
                        month:     'Mois',
                        week:      'Semaine',
                        list:      'Liste',
                    },
                    selectable:            true,
                    editable:              true,
                    eventStartEditable:    true,
                    eventDurationEditable: false,
                    initialDate:           '{{ now()->format("Y-m-d") }}',
                    events,

                    select(info) {
                        modalShow('CreateEvent');
                        initChoices();
                        const dateInput = document.getElementById('Start-date');
                        if (dateInput) dateInput.value = info.startStr;
                    },

                    eventClick(info) {
                        const ev   = info.event;
                        const date = ev.startStr;
                        const seen = ev.extendedProps.seen;

                        modalShow('EventInfo');

                        document.getElementById('modal_video_title').textContent  = ev.title;
                        document.getElementById('modal_video_name').textContent   = ev.title;
                        document.getElementById('modal_video_date').textContent   = formatDate(date);
                        document.getElementById('modal_date_display').textContent = formatDate(date);

                        document.getElementById('modal_seen_badge').innerHTML = seen
                            ? '<span style="display:inline-flex;align-items:center;gap:0.375rem;font-size:0.75rem;font-weight:700;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:0.3rem 0.75rem;border-radius:9999px;">✓ Vue</span>'
                            : '<span style="display:inline-flex;align-items:center;gap:0.375rem;font-size:0.75rem;font-weight:700;background:#f9fafb;border:1px solid #e5e7eb;color:#6b7280;padding:0.3rem 0.75rem;border-radius:9999px;">En attente</span>';

                        document.getElementById('deleteEventForm').action =
                            deleteUrl.replace('__ID__', ev.id);
                    },

                    eventDrop(info) {
                        pendingRevert  = info.revert;
                        pendingEvent   = info.event;
                        pendingNewDate = info.event.startStr;

                        modalShow('DragConfirm');
                        document.getElementById('drag_confirm_text').textContent =
                            '"' + info.event.title + '" déplacée au ' + formatDate(pendingNewDate);
                    },
                });

                calendar.render();

                /* ═══════════════════════════════════════
                   DRAG CONFIRM (event delegation)
                ═══════════════════════════════════════ */
                document.body.addEventListener('click', function (e) {
                    if (e.target.closest('#drag_confirm_btn')) {
                        if (!pendingEvent) return;
                        fetch(updateUrl.replace('__ID__', pendingEvent.id), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-HTTP-Method-Override': 'PUT',
                            },
                            body: JSON.stringify({ date: pendingNewDate }),
                        }).then(res => { if (!res.ok) pendingRevert?.(); })
                            .catch(() => pendingRevert?.());

                        modalHide('DragConfirm');
                        pendingRevert = pendingEvent = pendingNewDate = null;
                    }

                    if (e.target.closest('#drag_cancel')) {
                        pendingRevert?.();
                        modalHide('DragConfirm');
                        pendingRevert = pendingEvent = pendingNewDate = null;
                    }
                });

            }); // end DOMContentLoaded
        </script>
    @endpush

</x-layouts.client>
