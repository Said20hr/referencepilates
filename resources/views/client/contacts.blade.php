<x-layouts.client title_page="Espace client | Contactez-nous">
    @if(request()->boolean('embed'))
        @push('head')
            <style>
                /* Shown inside the floating "Parler à un coach" panel: only the chat. */
                html, body { overflow: hidden !important; background: #fff !important; }
                body * { visibility: hidden; }
                .rp-chat-wrap, .rp-chat-wrap * { visibility: visible; }
                .rp-chat-wrap { position: fixed !important; inset: 0 !important; z-index: 99999; border-radius: 0 !important; border: 0 !important; min-height: 0 !important; box-shadow: none !important; }
                .rp-chat-wrap .rp-chat-msgs { flex: 1 1 auto; overflow-y: auto; min-height: 0 !important; }
                .rp-chat-wrap > * { flex-shrink: 0; }
                .rp-chat-wrap > .rp-chat-msgs { flex-shrink: 1; }
                .rp-chat-wrap .rp-chat-inp-area { min-width: 0; width: 0; }
            </style>
        @endpush
    @endif
    <div class="min-h-screen pb-40" style="background:#f5f0eb;">
        <div class="container px-6 py-16">

            <div class="mb-10">
                <h1 class="rp-heading rp-heading--sm mb-4">Parlez à Saïda et Cyrille</h1>
                <p class="rp-body-text">
                    Notre assistant répond instantanément, et si besoin Saïda ou Cyrille prend le relais.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                {{-- ══ LEFT ══ --}}
                <div class="lg:col-span-2 flex flex-col gap-6">

                    {{-- Banners --}}
                    @if(session()->has('success_message'))
                        <div class="flex items-center gap-4 px-5 py-4 bg-teal-50 border border-teal-200 rounded-2xl">
                    <span class="shrink-0 w-9 h-9 rounded-xl bg-teal-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                            <div>
                                <p class="text-sm font-bold text-teal-700">Message envoyé !</p>
                                <p class="text-xs text-teal-600 mt-0.5">{{ session()->get('success_message') }}</p>
                            </div>
                        </div>
                    @endif

                    @if(session()->has('error_message'))
                        <div class="flex items-center gap-4 px-5 py-4 bg-amber-50 border border-amber-200 rounded-2xl">
                    <span class="shrink-0 w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    </span>
                            <div>
                                <p class="text-sm font-bold text-amber-700">Action non autorisée</p>
                                <p class="text-xs text-amber-600 mt-0.5">{{ session()->get('error_message') }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Pending limit warning --}}
                    @if($pendingCount >= 2)
                        <div class="flex items-start gap-4 px-5 py-5 bg-amber-50 border border-amber-200 rounded-2xl">
                    <span class="shrink-0 w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center mt-0.5">
                        <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                            <div>
                                <p class="text-sm font-bold text-amber-800">2 messages en attente de réponse</p>
                                <p class="text-xs text-amber-700 mt-1 leading-relaxed">Saïda et Cyrille n'ont pas encore répondu à vos messages précédents. Merci de patienter — ils reviennent vers vous sous 24 à 48h.</p>
                            </div>
                        </div>
                    @endif

                    {{-- ══ CHATBOT ══ --}}
                    <div class="rp-chat-wrap">

                        <div class="rp-chat-hdr">
                            <div class="rp-chat-hdr-stripe"></div>
                            <div class="rp-chat-hdr-body">
                                <div class="rp-chat-av">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                                    </svg>
                                    <span class="rp-chat-dot"></span>
                                </div>
                                <div class="rp-chat-hdr-text">
                                    <p class="rp-chat-hdr-name">Assistant Pilates</p>
                                    <p class="rp-chat-hdr-status">
                                        <span class="rp-chat-status-led"></span>
                                        En ligne · Répond instantanément
                                    </p>
                                </div>
                                <div class="rp-chat-coaches-av">
                                    <img src="{{ asset('guest/img/coaches/Cyrille.webp') }}" alt="Cyrille" class="rp-coach-chip">
                                    <img src="{{ asset('guest/img/coaches/Saida.webp') }}"   alt="Saïda"   class="rp-coach-chip rp-coach-chip--shift">
                                    <span class="rp-chat-relay-label">Coachs disponibles</span>
                                </div>
                            </div>
                        </div>

                        @if(request()->boolean('embed') && (session()->has('success_message') || session()->has('error_message')))
                            <div style="margin:12px 14px 0;padding:10px 14px;border-radius:12px;font-size:13px;line-height:1.5;{{ session()->has('success_message') ? 'background:#ecf6f4;color:#2f5f58;border:1px solid #bcdcd8;' : 'background:#fff7ed;color:#9a3412;border:1px solid #fed7aa;' }}">
                                {{ session()->get('success_message') ?? session()->get('error_message') }}
                            </div>
                        @endif
                        <div class="rp-chat-msgs" id="chat-msgs"></div>
                        <div class="rp-chat-chips" id="chat-chips"></div>

                        {{-- Escalation form --}}
                        <div id="escalate-form" style="display:none;">
                            <form method="POST" action="{{ route('dashboard.contacts.store') }}" id="escalate-form-el">
                                @csrf
                                <input type="hidden" name="name"    value="{{ auth()->user()->name }}">
                                <input type="hidden" name="email"   value="{{ auth()->user()->email }}">
                                <input type="hidden" name="subject" id="esc-subject" value="Message via chatbot">
                                @if(request()->boolean('embed'))<input type="hidden" name="embed" value="1">@endif
                                <div class="rp-esc-form-body">
                                <textarea name="question" id="esc-msg" rows="3"
                                          class="rp-esc-textarea"
                                          placeholder="Décrivez votre question en détail…"></textarea>
                                    <button type="submit" class="rp-esc-btn">
                                        <svg viewBox="0 0 24 24" fill="currentColor" style="width:16px;height:16px;flex-shrink:0;">
                                            <path d="M3.478 2.405a.75.75 0 00-.926.94l2.432 7.905H13.5a.75.75 0 010 1.5H4.984l-2.432 7.905a.75.75 0 00.926.94 60.519 60.519 0 0018.445-8.986.75.75 0 000-1.218A60.517 60.517 0 003.478 2.405z"/>
                                        </svg>
                                        Envoyer à Saïda &amp; Cyrille
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Input row --}}
                        <div class="rp-chat-inp-row" id="chat-inp-row">
                        <textarea id="chat-inp" class="rp-chat-inp-area"
                                  placeholder="Écrivez votre message…" rows="1" cols="2"
                                  onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();rpSend();}"></textarea>
                            <button type="button" onclick="rpSend()" class="rp-chat-send-btn" aria-label="Envoyer">
                                <svg viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;">
                                    <path d="M3.478 2.405a.75.75 0 00-.926.94l2.432 7.905H13.5a.75.75 0 010 1.5H4.984l-2.432 7.905a.75.75 0 00.926.94 60.519 60.519 0 0018.445-8.986.75.75 0 000-1.218A60.517 60.517 0 003.478 2.405z"/>
                                </svg>
                            </button>
                        </div>

                    </div>

                    {{-- ══ Message history ══ --}}
                    @if(count($messages) > 0)
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                            <div class="flex items-center justify-between mb-6">
                                <p class="rp-label">Historique de vos messages</p>
                                @if($pendingCount > 0)
                                    <span class="text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-200 px-3 py-1 rounded-full">
                            {{ $pendingCount }} en attente
                        </span>
                                @endif
                            </div>
                            <div class="flex flex-col gap-5">
                                @foreach($messages as $index => $msg)
                                    @php
                                        $palettes = [
                                            ['bg'=>'#f1f7f6','border'=>'#bcdcd8','icon_bg'=>'#3d7b74','accent'=>'#336660'],
                                            ['bg'=>'#fdf6f2','border'=>'#f5c6a0','icon_bg'=>'#c2410c','accent'=>'#9a3412'],
                                            ['bg'=>'#faf5ff','border'=>'#d8b4fe','icon_bg'=>'#3d7b74','accent'=>'#3d7b74'],
                                            ['bg'=>'#eff6ff','border'=>'#93c5fd','icon_bg'=>'#2563eb','accent'=>'#1d4ed8'],
                                            ['bg'=>'#fefce8','border'=>'#fde047','icon_bg'=>'#ca8a04','accent'=>'#a16207'],
                                        ];
                                        $p = $palettes[$index % count($palettes)];
                                    @endphp
                                    <div class="rounded-2xl border overflow-hidden shadow-sm" style="border-color:{{ $p['border'] }};">
                                        <div class="flex items-start justify-between gap-3 px-5 py-4"
                                             style="background:{{ $p['bg'] }}; border-bottom:1px solid {{ $p['border'] }};">
                                            <div class="flex items-start gap-3">
                                    <span class="shrink-0 w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black text-white mt-0.5"
                                          style="background:{{ $p['icon_bg'] }};">{{ $index + 1 }}</span>
                                                <div>
                                                    <p class="text-sm font-bold text-gray-900 leading-snug">{{ $msg->subject }}</p>
                                                    <p class="text-xs font-semibold mt-0.5" style="color:{{ $p['accent'] }};">
                                                        {{ $msg->created_at?->diffForHumans() ?? '' }}
                                                    </p>
                                                </div>
                                            </div>
                                            @if($msg->answer)
                                                <span class="shrink-0 flex items-center gap-1.5 text-xs font-bold bg-teal-50 border border-teal-200 text-teal-700 px-3 py-1 rounded-full mt-0.5">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    Répondu
                                </span>
                                            @else
                                                <span class="shrink-0 flex items-center gap-1.5 text-xs font-bold bg-amber-50 border border-amber-200 text-amber-600 px-3 py-1 rounded-full mt-0.5">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    En attente
                                </span>
                                            @endif
                                        </div>
                                        <div class="px-5 py-4 bg-white">
                                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Votre message</p>
                                            <p class="text-sm text-gray-600 leading-relaxed line-clamp-3">{{ $msg->question }}</p>
                                        </div>
                                        <div class="px-5 py-4 border-t" style="border-color:{{ $p['border'] }}; background:{{ $p['bg'] }};">
                                            @if($msg->answer)
                                                <div class="flex items-start gap-3">
                                    <span class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center mt-0.5" style="background:{{ $p['icon_bg'] }};">
                                        <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                    </span>
                                                    <div>
                                                        <p class="text-xs font-bold uppercase tracking-widest mb-1.5" style="color:{{ $p['accent'] }};">Réponse de l'instructeur</p>
                                                        <p class="text-sm text-gray-700 leading-relaxed">{{ $msg->answer }}</p>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="flex items-center gap-2.5">
                                                    <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    <p class="text-xs text-gray-400 italic">En cours de traitement — réponse sous 24 à 48h.</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                {{-- ══ SIDEBAR ══ --}}
                <div class="flex flex-col gap-6">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                        <p class="rp-label mb-5">Vos instructeurs</p>
                        <div class="flex flex-col gap-5">
                            <div class="flex items-start gap-4">
                                <img src="{{ asset('guest/img/coaches/Cyrille.webp') }}" alt="Cyrille"
                                     class="w-16 h-16 rounded-2xl object-cover object-top border border-gray-100 shadow-sm shrink-0">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Cyrille PESCHER</p>
                                    <p class="text-xs font-semibold mt-0.5" style="color:#5a9e96;">Formateur & Instructeur</p>
                                    <p class="text-xs text-gray-400 leading-relaxed mt-1.5">Expert de la méthode Pilates, passionné par la transmission.</p>
                                </div>
                            </div>
                            <div class="h-px bg-gray-100"></div>
                            <div class="flex items-start gap-4">
                                <img src="{{ asset('guest/img/coaches/Saida.webp') }}" alt="Saïda"
                                     class="w-16 h-16 rounded-2xl object-cover object-top border border-gray-100 shadow-sm shrink-0">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Saïda SOLA</p>
                                    <p class="text-xs font-semibold mt-0.5" style="color:#5a9e96;">Instructrice Pilates</p>
                                    <p class="text-xs text-gray-400 leading-relaxed mt-1.5">Guide avec bienveillance et précision à chaque séance.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                        <p class="rp-label mb-5">Infos pratiques</p>
                        <ul class="flex flex-col gap-4">
                            <li class="flex items-center gap-4">
                            <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Délai de réponse</p>
                                    <p class="text-base font-bold text-gray-800">Sous 24 à 48h</p>
                                </div>
                            </li>
                            <li class="h-px bg-gray-100"></li>
                            <li class="flex items-center gap-4">
                            <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Email direct</p>
                                    <p class="text-sm font-bold text-gray-800">contact@referencepilates.com</p>
                                </div>
                            </li>
                            <li class="h-px bg-gray-100"></li>
                            <li class="flex items-center gap-4">
                            <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Téléphone</p>
                                    <p class="text-base font-bold text-gray-800">06.61.87.98.70</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    {{-- Pending status card --}}
                    @if($pendingCount > 0)
                        <div class="rounded-2xl px-6 py-6 border border-amber-200 bg-amber-50">
                            <p class="text-xs font-bold uppercase tracking-widest text-amber-600 mb-2">Messages en attente</p>
                            <p class="text-2xl font-bold text-amber-700 mb-1">{{ $pendingCount }} / 2</p>
                            <p class="text-xs text-amber-600 leading-relaxed">
                                Vous pouvez envoyer {{ 2 - $pendingCount }} message{{ (2 - $pendingCount) > 1 ? 's' : '' }} supplémentaire{{ (2 - $pendingCount) > 1 ? 's' : '' }} avant d'attendre une réponse.
                            </p>
                            <div class="mt-3 h-1.5 bg-amber-200 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-500 rounded-full transition-all" style="width:{{ ($pendingCount / 2) * 100 }}%"></div>
                            </div>
                        </div>
                    @else
                        <div class="rounded-2xl px-6 py-7 bg-teal-600">
                            <p class="text-xs font-bold uppercase tracking-widest text-teal-200 mb-3">Bon à savoir</p>
                            <div class="rp-rule rp-rule--teal mb-4"></div>
                            <p class="text-sm text-white leading-relaxed" style="font-weight:300;">
                                Précisez votre niveau et vos objectifs — cela aide Saïda et Cyrille à vous répondre avec encore plus de précision.
                            </p>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <style>
        /* ── Chat wrap ── */
        .rp-chat-wrap {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #ece4da;
            display: flex;
            flex-direction: column;
            min-height: 520px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
        }

        /* Header */
        .rp-chat-hdr { background: linear-gradient(135deg,#322218 0%,#0f4c4c 100%); flex-shrink: 0; }
        .rp-chat-hdr-stripe { height: 3px; background: linear-gradient(90deg,#5a9e96,#c8a96a,#5a9e96); }
        .rp-chat-hdr-body { padding: 14px 18px; display: flex; align-items: center; gap: 12px; }
        .rp-chat-av {
            width: 42px; height: 42px; border-radius: 50%;
            background: rgba(90,158,150,0.2); border: 1.5px solid rgba(90,158,150,0.45);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; position: relative;
        }
        .rp-chat-av svg { width: 18px; height: 18px; color: #5dcaa5; }
        .rp-chat-dot {
            position: absolute; bottom: 1px; right: 1px;
            width: 10px; height: 10px; border-radius: 50%;
            background: #4ade80; border: 2px solid #322218;
        }
        .rp-chat-hdr-text { flex: 1; min-width: 0; }
        .rp-chat-hdr-name {
            font-family: var(--rp-display);
            font-size: 13px; font-weight: 400; color: #fff;
            letter-spacing: 0.07em; margin-bottom: 2px;
        }
        .rp-chat-hdr-status { display: flex; align-items: center; gap: 5px; font-size: 11px; color: rgba(255,255,255,0.45); }
        .rp-chat-status-led { width: 6px; height: 6px; border-radius: 50%; background: #4ade80; flex-shrink: 0; }
        .rp-chat-coaches-av { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }
        .rp-coach-chip { width: 26px; height: 26px; border-radius: 50%; object-fit: cover; object-position: top; border: 2px solid rgba(255,255,255,0.15); }
        .rp-coach-chip--shift { margin-left: -8px; }
        .rp-chat-relay-label { font-size: 10px; color: rgba(255,255,255,0.35); white-space: nowrap; margin-left: 5px; }

        /* Messages */
        .rp-chat-msgs {
            flex: 1; overflow-y: auto; padding: 20px 18px 10px;
            display: flex; flex-direction: column; gap: 12px;
            scrollbar-width: thin; scrollbar-color: #ece4da transparent;
            background: #f8fafc; min-height: 280px;
        }
        .rp-msg { display: flex; gap: 9px; align-items: flex-end; max-width: 82%; }
        .rp-msg.rp-bot { align-self: flex-start; }
        .rp-msg.rp-usr { align-self: flex-end; flex-direction: row-reverse; }
        .rp-msg-av {
            width: 28px; height: 28px; border-radius: 50%;
            background: linear-gradient(135deg,#5a9e96,#336660);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .rp-msg-av svg { width: 13px; height: 13px; color: #fff; }
        .rp-msg-av.rp-usr-av { background: linear-gradient(135deg,#334155,#322218); }
        .rp-bubble {
            padding: 10px 14px; font-size: 13px; line-height: 1.75;
            border-radius: 18px; max-width: 100%;
            font-family: var(--rp-body);
        }
        .rp-bot .rp-bubble {
            background: #fff; color: #322218;
            border-radius: 4px 18px 18px 18px;
            border: 1px solid #ece4da;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .rp-usr .rp-bubble {
            background: linear-gradient(135deg,#322218,#0f4c4c);
            color: #fff; border-radius: 18px 4px 18px 18px;
        }
        .rp-bubble strong { font-weight: 700; }
        .rp-chat-ts { font-size: 10px; color: #94a3b8; text-align: center; }

        /* Chips */
        .rp-chat-chips {
            padding: 8px 16px 10px; display: flex;
            flex-wrap: wrap; gap: 7px; background: #f8fafc;
            border-top: 1px solid #f1f5f9; flex-shrink: 0;
        }
        .rp-chip {
            background: #fff; border: 1.5px solid #ece4da;
            border-radius: 999px; padding: 7px 13px;
            font-size: 12px; font-weight: 600; color: #334155;
            cursor: pointer; transition: all .18s;
            font-family: var(--rp-body);
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            user-select: none;
        }
        .rp-chip:hover { background: #0f4c4c; color: #fff; border-color: #0f4c4c; transform: translateY(-1px); }
        .rp-chip.rp-chip--teal { border-color: #5a9e96; color: #336660; background: #f1f7f6; }
        .rp-chip.rp-chip--teal:hover { background: #5a9e96; color: #fff; border-color: #5a9e96; }

        /* Typing */
        .rp-typing {
            display: flex; gap: 4px; align-items: center;
            padding: 10px 14px; background: #fff;
            border-radius: 4px 18px 18px 18px;
            border: 1px solid #ece4da;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .rp-typing span {
            width: 6px; height: 6px; border-radius: 50%;
            background: #94a3b8; animation: rp-bounce .9s infinite;
            flex-shrink: 0;
        }
        .rp-typing span:nth-child(2) { animation-delay: .15s; }
        .rp-typing span:nth-child(3) { animation-delay: .3s; }
        @keyframes rp-bounce { 0%,60%,100%{transform:translateY(0)} 30%{transform:translateY(-5px)} }

        /* Escalation card */
        .rp-escalate-card {
            background: #fff; border: 1.5px dashed #cbd5e1;
            border-radius: 16px; padding: 15px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .rp-escalate-card > p { font-size: 13px; color: #475569; line-height: 1.75; }
        .rp-escalate-coaches { display: flex; gap: 8px; margin-top: 11px; flex-wrap: wrap; }
        .rp-escalate-pill {
            display: flex; align-items: center; gap: 9px;
            background: #f8fafc; border: 1px solid #ece4da;
            border-radius: 12px; padding: 8px 12px; flex: 1; min-width: 120px;
        }
        .rp-escalate-init {
            width: 28px; height: 28px; border-radius: 50%;
            background: linear-gradient(135deg,#322218,#0f4c4c);
            color: #c8a96a; font-size: 11px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .rp-escalate-name { font-size: 12px; font-weight: 700; color: #322218; line-height: 1.3; }
        .rp-escalate-role { font-size: 10px; color: #94a3b8; }

        /* Escalation form */
        .rp-esc-form-body {
            padding: 12px 16px 14px; background: #f1f7f6;
            border-top: 1px solid #d1fae5; flex-shrink: 0;
            display: flex; flex-direction: column; gap: 10px;
        }
        .rp-esc-textarea {
            width: 100%; border: 1.5px solid #a7f3d0; border-radius: 12px;
            padding: 10px 13px; font-size: 13px; color: #322218;
            font-family: var(--rp-body);
            resize: none; outline: none; background: #fff;
            transition: border-color .2s; box-sizing: border-box;
        }
        .rp-esc-textarea:focus { border-color: #5a9e96; }
        .rp-esc-btn {
            width: 100%; background: #336660; color: #fff;
            border: none; border-radius: 10px; padding: 12px 18px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            font-family: var(--rp-body);
            transition: background .2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .rp-esc-btn:hover { background: #5a9e96; }

        /* ── INPUT ROW — fixed sizing ── */
        .rp-chat-inp-row {
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            flex-shrink: 0;
            min-height: 68px;
            box-sizing: border-box;
            width: 94%;
        }
        .rp-chat-inp-area {
            flex: 1;
            border: 1px solid #ece4da;
            border-radius: 12px;
            padding: 13px 13px;
            font-size: 13px;
            line-height: 1.5;
            font-family: var(--rp-body);
            color: #322218;
            resize: none;
            outline: none;
            height: 44px;
            min-height: 44px;
            background: #f8fafc;
            transition: border-color .2s;
            box-sizing: border-box;
            overflow: hidden;
            display: block;
        }
        .rp-chat-inp-area:focus { border-color: #5a9e96; background: #fff; }

        /* ── SEND BUTTON — explicit sizing ── */
        .rp-chat-send-btn {
            width: 44px;
            height: 44px;
            min-width: 44px;
            min-height: 44px;
            border-radius: 12px;
            background: #322218;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background .2s, transform .15s;
            padding: 0;
            box-sizing: border-box;
        }
        .rp-chat-send-btn:hover { background: #5a9e96; transform: scale(1.06); }
        .rp-chat-send-btn:active { transform: scale(0.96); }

        /* Sent state */
        .rp-chat-sent-state {
            padding: 14px 18px;
            border-top: 1px solid #ece4da;
            background: #f1f7f6;
            text-align: center;
            flex-shrink: 0;
        }
        .rp-chat-sent-state p {
            font-size: 12px; color: #336660; font-weight: 500;
            font-family: var(--rp-body);
        }
    </style>

    <script>
        (function(){
            const firstName   = @json(auth()->user()->greetingName());
            const askUrl      = @json(route('dashboard.assistant'));
            const csrf        = @json(csrf_token());
            const pendingCount = {{ $pendingCount }};
            const maxPending  = 2;
            const canSend     = pendingCount < maxPending;

            const msgsEl  = document.getElementById('chat-msgs');
            const chipsEl = document.getElementById('chat-chips');
            const inpEl   = document.getElementById('chat-inp');
            const escForm = document.getElementById('escalate-form');
            const inpRow  = document.getElementById('chat-inp-row');

            const BOT_AV = `<div class="rp-msg-av"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg></div>`;
            const USR_AV = `<div class="rp-msg-av rp-usr-av"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 110-10 5 5 0 010 10zm0 2a8 8 0 00-8 8h16a8 8 0 00-8-8z"/></svg></div>`;

            const KB = {
                '__menu__': { chips: ['Pilates & exercices','Mon abonnement','Planning & cours','Problème technique','Parler aux coachs'] },
                'Pilates & exercices': { reply: `Le Pilates renforce les muscles profonds, améliore la posture et développe la conscience corporelle.`, chips: ['Pour débutants','Exercices dos','Reformer','Respiration Pilates','Fréquence idéale','Retour au menu'] },
                'Pour débutants': { reply: `Je recommande de commencer par <strong>«&nbsp;Les indispensables&nbsp;»</strong> — des vidéos qui posent les fondations : placement, respiration et alignement.`, chips: ['Durée des séances','Fréquence idéale','Retour au menu'] },
                'Exercices dos': { reply: `Le Pilates est excellent pour le dos. La catégorie <strong>«&nbsp;Pilates tapis&nbsp;»</strong> inclut des exercices de mobilité vertébrale adaptés à tous niveaux.`, chips: ['Pour débutants','Retour au menu'] },
                'Reformer': { reply: `Nos vidéos reformer sont dans <strong>«&nbsp;Pilates avec matériel&nbsp;»</strong>. La résistance des ressorts permet un travail musculaire en profondeur.`, chips: ['Matériel nécessaire','Retour au menu'] },
                'Matériel nécessaire': { reply: `Séances tapis : <strong>aucun matériel requis</strong>. Petit matériel : magic circle, foam roller ou swiss ball.`, chips: ['Retour au menu'] },
                'Respiration Pilates': { reply: `Inspire pour préparer, expire dans l'effort. Cyrille explique la <strong>respiration latéro-postérieure</strong> dans les vidéos Indispensables.`, chips: ['Pour débutants','Retour au menu'] },
                'Durée des séances': { reply: `Séances courtes : <strong>10–20 min</strong>. Séances complètes : <strong>30–60 min</strong>. Progressez à votre rythme.`, chips: ['Fréquence idéale','Retour au menu'] },
                'Fréquence idéale': { reply: `<strong>3 fois par semaine</strong> est idéal. Les premières semaines, 2 séances suffisent. La régularité prime sur l'intensité !`, chips: ['Retour au menu'] },
                'Mon abonnement': { reply: `Je peux vous aider avec votre abonnement. Que souhaitez-vous savoir ?`, chips: ['Tarif & formules','Résilier','Problème de paiement','Accès refusé','Retour au menu'] },
                'Tarif & formules': { reply: `L'abonnement mensuel donne accès <strong>illimité à toutes les vidéos</strong>. Le tarif est sur la page d'inscription — accès immédiat à la souscription.`, chips: ['Résilier','Retour au menu'] },
                'Résilier': { reply: `Résiliez à tout moment dans <strong>«&nbsp;Mon abonnement&nbsp;»</strong>. Vous gardez l'accès jusqu'à la fin de la période déjà payée.`, chips: ['Retour au menu'] },
                'Problème de paiement': { reply: `Vérifiez que votre carte est valide. Si le problème persiste, nos coachs peuvent vous aider.`, chips: ['Parler aux coachs','Retour au menu'] },
                'Accès refusé': { reply: `Vérifiez l'état de votre abonnement dans <strong>«&nbsp;Mon abonnement&nbsp;»</strong>. Un compte ne s'utilise que sur un appareil à la fois : si vous avez été déconnectée, reconnectez-vous simplement.`, chips: ['Parler aux coachs','Retour au menu'] },
                'Planning & cours': { reply: `Les vidéos sont accessibles <strong>24h/24, 7j/7</strong>. Dans <strong>«&nbsp;Mon programme&nbsp;»</strong>, planifiez une séance : vous recevez un email le matin et un rappel avant l'heure.`, chips: ['Nouvelles vidéos','Organisation des catégories','Retour au menu'] },
                'Nouvelles vidéos': { reply: `De nouvelles vidéos arrivent régulièrement et vous recevez un email à chaque nouveauté. Le filtre <strong>«&nbsp;Nouvelles séances&nbsp;»</strong> les affiche en premier.`, chips: ['Retour au menu'] },
                'Organisation des catégories': { reply: `Sur la page Vidéos, <strong>«&nbsp;Trouver une séance&nbsp;»</strong> filtre par catégorie, niveau, durée et progression (pas commencées, en cours, vues).`, chips: ['Retour au menu'] },
                'Problème technique': { reply: `Quel type de problème rencontrez-vous ?`, chips: ['Vidéo ne charge pas','Connexion impossible','Sur mobile','Autre bug','Retour au menu'] },
                'Vidéo ne charge pas': { reply: `1. <strong>Videz le cache</strong> du navigateur<br>2. Testez Chrome ou Firefox<br>3. Désactivez AdBlock/VPN<br>4. Vérifiez votre connexion.<br>Si ça persiste, nos coachs peuvent intervenir.`, chips: ['Parler aux coachs','Retour au menu'] },
                'Connexion impossible': { reply: `Utilisez <strong>«&nbsp;Mot de passe oublié&nbsp;»</strong> si besoin. Si votre compte est bloqué, contactez nos instructeurs.`, chips: ['Parler aux coachs','Retour au menu'] },
                'Sur mobile': { reply: `Fonctionne très bien sur Chrome ou Safari mobile. Ajoutez le site à votre écran d'accueil pour une expérience optimale.`, chips: ['Retour au menu'] },
                'Autre bug': { reply: `Décrivez le bug (navigateur, appareil, ce qui se passe). Nos instructeurs transmettront l'info à l'équipe technique.`, chips: ['Parler aux coachs','Retour au menu'] },
                'Retour au menu': { reply: `Sur quoi puis-je vous aider ?`, chips: ['Pilates & exercices','Mon abonnement','Planning & cours','Problème technique','Parler aux coachs'] },
                'Parler aux coachs': { escalate: true }
            };

            function addMsg(html, who) {
                const row = document.createElement('div');
                row.className = `rp-msg ${who === 'bot' ? 'rp-bot' : 'rp-usr'}`;
                row.innerHTML = (who === 'bot' ? BOT_AV : USR_AV) + `<div class="rp-bubble">${html}</div>`;
                msgsEl.appendChild(row);
                msgsEl.scrollTop = msgsEl.scrollHeight;
            }

            function addTs(t) {
                const d = document.createElement('div');
                d.className = 'rp-chat-ts'; d.textContent = t;
                msgsEl.appendChild(d);
            }

            function showTyping() {
                const row = document.createElement('div');
                row.className = 'rp-msg rp-bot'; row.id = 'rp-typing';
                row.innerHTML = BOT_AV + `<div class="rp-typing"><span></span><span></span><span></span></div>`;
                msgsEl.appendChild(row); msgsEl.scrollTop = msgsEl.scrollHeight;
            }

            function removeTyping() {
                const t = document.getElementById('rp-typing'); if(t) t.remove();
            }

            function setChips(arr) {
                chipsEl.innerHTML = '';
                if(!arr || !canSend) return;
                arr.forEach(label => {
                    const c = document.createElement('div');
                    c.className = 'rp-chip' + (label === 'Parler aux coachs' ? ' rp-chip--teal' : '');
                    c.textContent = label;
                    c.onclick = () => pick(label);
                    chipsEl.appendChild(c);
                });
            }

            function showEscalate() {
                const row = document.createElement('div');
                row.className = 'rp-msg rp-bot'; row.style.maxWidth = '92%';
                row.innerHTML = BOT_AV + `
        <div class="rp-escalate-card">
            <p>Je vais vous mettre en contact avec <strong>Saïda et Cyrille</strong> directement. Décrivez votre question ci-dessous 👇</p>
            <div class="rp-escalate-coaches">
                <div class="rp-escalate-pill"><div class="rp-escalate-init">C</div><div><p class="rp-escalate-name">Cyrille PESCHER</p><p class="rp-escalate-role">Instructeur & formateur</p></div></div>
                <div class="rp-escalate-pill"><div class="rp-escalate-init">S</div><div><p class="rp-escalate-name">Saïda SOLA</p><p class="rp-escalate-role">Instructrice Pilates</p></div></div>
            </div>
        </div>`;
                msgsEl.appendChild(row); msgsEl.scrollTop = msgsEl.scrollHeight;
                chipsEl.innerHTML = '';
                escForm.style.display = 'block';
                inpRow.style.display  = 'none';
            }

            function showSentState() {
                inpRow.style.display  = 'none';
                chipsEl.innerHTML = '';
                escForm.style.display = 'none';
                const d = document.createElement('div');
                d.className = 'rp-chat-sent-state';
                d.innerHTML = `<p>✓ Message envoyé — Saïda ou Cyrille vous répondra sous 24–48h. Consultez l'historique ci-dessous.</p>`;
                document.querySelector('.rp-chat-wrap').appendChild(d);
            }

            function pick(label) {
                addMsg(label, 'usr');
                chipsEl.innerHTML = '';
                showTyping();
                setTimeout(() => {
                    removeTyping();
                    const data = KB[label];
                    if (!data) { addMsg('Merci ! Saïda ou Cyrille vous répondra très prochainement.', 'bot'); return; }
                    if (data.escalate) { showEscalate(); return; }
                    addMsg(data.reply, 'bot');
                    setChips(data.chips);
                }, 700 + Math.random() * 450);
            }

            function escapeHtml(t) {
                const d = document.createElement('div'); d.textContent = t; return d.innerHTML;
            }

            let lastQuestion = '';

            function offerCoaches(question) {
                document.getElementById('esc-subject').value = question.substring(0, 80);
                document.getElementById('esc-msg').value     = question;
                showEscalate();
            }

            function setFollowUp() {
                chipsEl.innerHTML = '';
                [['Merci, c\'est clair', () => { addMsg('Merci, c\'est clair', 'usr'); addMsg('Avec plaisir ! Autre chose ?', 'bot'); setChips(KB['__menu__'].chips); }],
                 ['Envoyer ma question aux coachs', () => { addMsg('Je préfère poser la question aux coachs', 'usr'); offerCoaches(lastQuestion); }]
                ].forEach(([label, fn], i) => {
                    const c = document.createElement('div');
                    c.className = 'rp-chip' + (i === 1 ? ' rp-chip--teal' : '');
                    c.textContent = label; c.onclick = fn;
                    chipsEl.appendChild(c);
                });
            }

            window.rpSend = async function() {
                const v = inpEl.value.trim();
                if (!v) return;

                if (!canSend) {
                    addMsg('Vous avez déjà 2 messages en attente. Merci de patienter la réponse de nos coachs avant d\'envoyer un nouveau message.', 'bot');
                    return;
                }

                lastQuestion = v;
                addMsg(escapeHtml(v), 'usr');
                inpEl.value = '';
                chipsEl.innerHTML = '';
                showTyping();

                let data = null;
                try {
                    const res = await fetch(askUrl, {
                        method: 'POST', credentials: 'same-origin',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ question: v })
                    });
                    if (res.ok) data = await res.json();
                } catch (e) { /* falls back to the coaches */ }

                setTimeout(() => {
                    removeTyping();
                    if (!data) { addMsg('Je n\'arrive pas à répondre pour le moment. Vous pouvez envoyer votre question à Saïda et Cyrille.', 'bot'); offerCoaches(v); return; }

                    let html = data.answer;
                    if (data.links && data.links.length) {
                        html += '<div style="margin-top:10px;display:flex;flex-wrap:wrap;gap:6px;">' + data.links.map(l =>
                            `<a href="${l.url}" style="display:inline-block;padding:6px 12px;border-radius:999px;background:#3d7b74;color:#fff;font-size:12px;font-weight:600;text-decoration:none;">${escapeHtml(l.label)} →</a>`).join('') + '</div>';
                    }
                    addMsg(html, 'bot');

                    if (data.escalate) { offerCoaches(v); return; }
                    setFollowUp();
                }, 500 + Math.random() * 400);
            };

            /* ── Boot ── */
            addTs('Aujourd\'hui');
            showTyping();
            setTimeout(() => {
                removeTyping();
                if (!canSend) {
                    addMsg(`Bonjour <strong>${firstName}</strong> ! Vous avez actuellement <strong>${pendingCount} message${pendingCount > 1 ? 's' : ''}</strong> en attente de réponse. Saïda et Cyrille vous répondront très bientôt — consultez l'historique ci-dessous.`, 'bot');
                    inpRow.style.display = 'none';
                } else {
                    addMsg(`Bonjour <strong>${firstName}</strong> ! Je suis l'assistant de Référence Pilates. Sur quoi puis-je vous aider aujourd'hui ?`, 'bot');
                    setTimeout(() => {
                        showTyping();
                        setTimeout(() => { removeTyping(); setChips(KB['__menu__'].chips); }, 700); }, 400);
                }
            }, 1100);
        })();
    </script>

</x-layouts.client>
