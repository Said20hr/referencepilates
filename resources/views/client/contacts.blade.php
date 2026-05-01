<x-layouts.client title_page="Espace client | Contactez-nous">
    <div class="min-h-screen pb-40" style="background:#f5f0eb;">
        <div class="container px-6 py-16">

            {{-- ══════════════════════════════════════════════
                 HEADER
            ══════════════════════════════════════════════ --}}
            <div class="mb-10">
                <h1 class="rp-heading rp-heading--sm mb-4">
                    Parlez à Saïda et Cyrille
                </h1>
                <p class="rp-body-text">
                    Vos instructeurs sont là pour vous accompagner. Posez vos questions, ils vous répondront avec plaisir dans les meilleurs délais.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                {{-- ══════════════════════════════════════════════
                     LEFT — Form + History
                ══════════════════════════════════════════════ --}}
                <div class="lg:col-span-2 flex flex-col gap-6">

                    {{-- ── Success banner ── --}}
                    @if(session()->has('success'))
                        <div class="flex items-center gap-4 px-5 py-4
                                    bg-teal-50 border border-teal-200 rounded-2xl">
                            <span class="shrink-0 w-9 h-9 rounded-xl bg-teal-100 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-teal-700">Message envoyé avec succès !</p>
                                <p class="text-xs text-teal-600 mt-0.5">{{ session()->get('success') }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- ── Contact form ── --}}
                    <div class="!bg-white rounded-2xl border border-gray-300 shadow-sm px-7 py-7 ">
                        <p class="rp-label mb-6">Nouveau message</p>

                        <form method="POST" action="{{ route('dashboard.contacts.store') }}" class="flex flex-col gap-6">
                            @csrf

                            {{-- Name --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2.5">
                                    Nom et prénom <span class="text-red-400">*</span>
                                </label>
                                <input type="text" name="name"
                                       value="{{ auth()->user()->name }}"
                                       placeholder="Jean Dupont"
                                       class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                              text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                              focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                              transition-colors duration-150"/>
                            </div>

                            {{-- Phone + Email --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2.5">
                                        Téléphone <span class="text-red-400">*</span>
                                    </label>
                                    <input type="text" name="phone"
                                           value="{{ auth()->user()->phone }}"
                                           placeholder="06 00 00 00 00"
                                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                                  text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                                  transition-colors duration-150"/>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2.5">
                                        Adresse email <span class="text-red-400">*</span>
                                    </label>
                                    <input type="email" name="email"
                                           value="{{ auth()->user()->email }}"
                                           placeholder="jean@exemple.com"
                                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                                  text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                                  transition-colors duration-150"/>
                                </div>
                            </div>

                            {{-- Subject --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2.5">
                                    Objet de votre message <span class="text-red-400">*</span>
                                </label>
                                <input type="text" name="subject"
                                       placeholder="Ex : Question sur les cours débutants"
                                       class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                              text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                              focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                              transition-colors duration-150"/>
                                @error('subject')
                                <p class="mt-2 flex items-center gap-1.5 text-xs font-semibold text-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            {{-- Message --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2.5">
                                    Votre message <span class="text-red-400">*</span>
                                </label>
                                <textarea name="question" rows="6"
                                          placeholder="Partagez-nous votre question, votre demande ou toute information utile… nous vous lisons avec attention."
                                          class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                                 text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                                 focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                                 transition-colors duration-150 resize-none"></textarea>
                                @error('question')
                                <p class="mt-2 flex items-center gap-1.5 text-xs font-semibold text-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            {{-- Submit --}}
                            <div class="pt-1">
                                <button type="submit" class="rp-btn rp-btn--teal rp-btn--full w-full">
                                    <span class="rp-btn__main">Envoyer mon message</span>
                                    <span class="rp-btn__sub">Réponse garantie dans les plus brefs délais</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- ── Message history ── --}}
                    @if(count($messages) > 0)
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                            <p class="rp-label mb-6">Historique de vos messages</p>

                            <div class="flex flex-col gap-5">
                                @foreach($messages as $index => $msg)
                                    @php
                                        $palettes = [
                                            ['bg' => '#f0fdf9', 'border' => '#99f6e4', 'icon_bg' => '#0d9488', 'accent' => '#0f766e'],
                                            ['bg' => '#fdf6f2', 'border' => '#f5c6a0', 'icon_bg' => '#c2410c', 'accent' => '#9a3412'],
                                            ['bg' => '#faf5ff', 'border' => '#d8b4fe', 'icon_bg' => '#7c3aed', 'accent' => '#6d28d9'],
                                            ['bg' => '#eff6ff', 'border' => '#93c5fd', 'icon_bg' => '#2563eb', 'accent' => '#1d4ed8'],
                                            ['bg' => '#fefce8', 'border' => '#fde047', 'icon_bg' => '#ca8a04', 'accent' => '#a16207'],
                                        ];
                                        $p = $palettes[$index % count($palettes)];
                                    @endphp

                                    <div class="rounded-2xl border flex flex-col gap-0 overflow-hidden shadow-sm"
                                         style="border-color: {{ $p['border'] }};">

                                        {{-- ── Card header strip ── --}}
                                        <div class="flex items-start justify-between gap-3 px-5 py-4"
                                             style="background: {{ $p['bg'] }}; border-bottom: 1px solid {{ $p['border'] }};">

                                            <div class="flex items-start gap-3">
                                                {{-- Numbered avatar --}}
                                                <span class="shrink-0 w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black text-white mt-0.5"
                                                      style="background: {{ $p['icon_bg'] }};">
                                {{ $index + 1 }}
                            </span>
                                                <div>
                                                    <p class="text-sm font-bold text-gray-900 leading-snug">{{ $msg->subject }}</p>
                                                    <p class="text-xs font-semibold mt-0.5" style="color: {{ $p['accent'] }};">
                                                        {{ $msg->created_at?->diffForHumans() ?? '' }}
                                                    </p>
                                                </div>
                                            </div>

                                            {{-- Status badge --}}
                                            @if($msg->read)
                                                <span class="shrink-0 flex items-center gap-1.5 text-xs font-bold
                                         bg-teal-50 border border-teal-200 text-teal-700
                                         px-3 py-1 rounded-full mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Lu
                            </span>
                                            @else
                                                <span class="shrink-0 flex items-center gap-1.5 text-xs font-bold
                                         bg-amber-50 border border-amber-200 text-amber-600
                                         px-3 py-1 rounded-full mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                En attente
                            </span>
                                            @endif
                                        </div>

                                        {{-- ── Question body ── --}}
                                        <div class="px-5 py-4 bg-white">
                                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Votre message</p>
                                            <p class="text-sm text-gray-600 leading-relaxed line-clamp-3">
                                                {{ $msg->question }}
                                            </p>
                                        </div>

                                        {{-- ── Answer ── --}}
                                        <div class="px-5 py-4 border-t"
                                             style="border-color: {{ $p['border'] }}; background: {{ $p['bg'] }};">
                                            @if($msg->answer)
                                                <div class="flex items-start gap-3">
                                <span class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center mt-0.5"
                                      style="background: {{ $p['icon_bg'] }};">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                                    </svg>
                                </span>
                                                    <div>
                                                        <p class="text-xs font-bold uppercase tracking-widest mb-1.5" style="color: {{ $p['accent'] }};">
                                                            Réponse de l'instructeur
                                                        </p>
                                                        <p class="text-sm text-gray-700 leading-relaxed">{{ $msg->answer }}</p>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="flex items-center gap-2.5">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    <p class="text-xs text-gray-400 italic">
                                                        Pas encore de réponse — nos instructeurs vous répondront très prochainement.
                                                    </p>
                                                </div>
                                            @endif
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                {{-- ══════════════════════════════════════════════
                     RIGHT SIDEBAR
                ══════════════════════════════════════════════ --}}
                <div class="flex flex-col gap-6">

                    {{-- ── Instructors ── --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                        <p class="rp-label mb-5">Vos instructeurs</p>
                        <div class="flex flex-col gap-5">

                            <div class="flex items-start gap-4">
                                <img src="{{ asset('guest/img/coaches/cyrille.webp') }}"
                                     alt="Cyrille PESCHER"
                                     class="w-16 h-16 rounded-2xl object-cover object-top border border-gray-100 shadow-sm shrink-0">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Cyrille PESCHER</p>
                                    <p class="text-xs text-teal-600 font-semibold mt-0.5">Formateur & Instructeur Pilates</p>
                                    <p class="text-xs text-gray-400 leading-relaxed mt-1.5">
                                        Expert de la méthode Pilates, passionné par la transmission et le mouvement juste.
                                    </p>
                                </div>
                            </div>

                            <div class="h-px bg-gray-100"></div>

                            <div class="flex items-start gap-4">
                                <img src="{{ asset('guest/img/coaches/saida.webp') }}"
                                     alt="Saïda SOLA"
                                     class="w-16 h-16 rounded-2xl object-cover object-top border border-gray-100 shadow-sm shrink-0">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Saïda SOLA</p>
                                    <p class="text-xs text-teal-600 font-semibold mt-0.5">Instructrice Pilates</p>
                                    <p class="text-xs text-gray-400 leading-relaxed mt-1.5">
                                        Instructrice certifiée, elle guide avec bienveillance et précision à chaque séance.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- ── Practical info ── --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                        <p class="rp-label mb-5">Infos pratiques</p>
                        <ul class="flex flex-col gap-4">
                            <li class="flex items-center gap-4">
                                <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Délai de réponse</p>
                                    <p class="text-base font-bold text-gray-800">Sous 24 à 48h</p>
                                </div>
                            </li>
                            <li class="h-px bg-gray-100"></li>
                            <li class="flex items-center gap-4">
                                <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Email direct</p>
                                    <p class="text-sm font-bold text-gray-800">contact@referencepilates.com</p>
                                </div>
                            </li>
                            <li class="h-px bg-gray-100"></li>
                            <li class="flex items-center gap-4">
                                <span class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Téléphone</p>
                                    <p class="text-base font-bold text-gray-800">06.61.87.98.70</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    {{-- ── Tip card ── --}}
                    <div class="bg-teal-600 rounded-2xl px-6 py-7">
                        <p class="text-xs font-bold uppercase tracking-widest text-teal-200 mb-3">Bon à savoir</p>
                        <div class="rp-rule rp-rule--teal mb-4"></div>
                        <p class="text-sm font-semibold text-white leading-relaxed">
                            N'hésitez pas à nous préciser votre niveau et vos objectifs — cela nous aide à vous répondre avec encore plus de précision.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-layouts.client>
