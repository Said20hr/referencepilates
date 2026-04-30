<x-layouts.client title_page="Espace client | Contactez-nous">
    <div class="min-h-screen pb-40" style="background:#f5f0eb;">
        <div class="container mx-auto max-w-5xl px-6 xl:px-0 pt-28 pb-20">

            {{-- ── Header ── --}}
            <div class="mb-10">
                <p class="rp-label mb-2">Support</p>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Parlez à Saïda et Cyrille
                </h1>
                <p class="text-sm text-gray-500 leading-relaxed max-w-xl">
                    Vos instructeurs sont là pour vous accompagner. Posez vos questions, ils vous répondront avec plaisir dans les meilleurs délais.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- ── Left: form + message history ── --}}
                <div class="lg:col-span-2 flex flex-col gap-6">

                    {{-- Success --}}
                    @if(session()->has('success'))
                        <div class="flex items-center gap-3 px-4 py-3.5
                                    bg-teal-50 border border-teal-200 rounded-2xl">
                            <span class="shrink-0 w-7 h-7 rounded-lg bg-teal-100 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-teal-700">Message envoyé avec succès !</p>
                                <p class="text-xs text-teal-600 mt-0.5">{{ session()->get('success') }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Contact form --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-5">Nouveau message</p>

                        <form method="POST" action="{{ route('dashboard.contacts.store') }}" class="flex flex-col gap-5">
                            @csrf

                            {{-- Name --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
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
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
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
                                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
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
                                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                                    Objet de votre message <span class="text-red-400">*</span>
                                </label>
                                <input type="text" name="subject"
                                       placeholder="Ex : Question sur les cours débutants"
                                       class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                              text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                              focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                              transition-colors duration-150"/>
                                @error('subject')
                                <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            {{-- Question --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                                    Votre message <span class="text-red-400">*</span>
                                </label>
                                <textarea name="question" rows="5"
                                          placeholder="Partagez-nous votre question, votre demande ou toute information utile… nous vous lisons avec attention."
                                          class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                                 text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                                 focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                                 transition-colors duration-150 resize-none"></textarea>
                                @error('question')
                                <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            {{-- Submit --}}
                            <button type="submit" class="rp-btn rp-btn--teal rp-btn--full w-full">
                                <span class="rp-btn__main">Envoyer mon message</span>
                                <span class="rp-btn__sub">Réponse garantie dans les plus brefs délais</span>
                            </button>
                        </form>
                    </div>

                    {{-- Message history --}}
                    @if(count($messages) > 0)
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6">
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-5">
                                Historique de vos messages
                            </p>
                            <div class="flex flex-col gap-4">
                                @foreach($messages as $msg)
                                    <div class="p-4 rounded-xl border border-gray-100 bg-gray-50 flex flex-col gap-2">

                                        {{-- Subject + read badge --}}
                                        <div class="flex items-start justify-between gap-3">
                                            <p class="text-sm font-bold text-gray-900">{{ $msg->subject }}</p>
                                            @if($msg->read)
                                                <span class="shrink-0 flex items-center gap-1 text-xs font-bold
                                                             bg-teal-50 border border-teal-100 text-teal-700
                                                             px-2.5 py-1 rounded-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    Lu
                                                </span>
                                            @else
                                                <span class="shrink-0 flex items-center gap-1 text-xs font-bold
                                                             bg-gray-100 border border-gray-200 text-gray-500
                                                             px-2.5 py-1 rounded-full">
                                                    En attente
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Question --}}
                                        <p class="text-xs text-gray-500 leading-relaxed line-clamp-2">
                                            {{ $msg->question }}
                                        </p>

                                        {{-- Answer --}}
                                        @if($msg->answer)
                                            <div class="mt-1 pt-3 border-t border-dashed border-gray-200">
                                                <p class="text-xs font-bold uppercase tracking-widest text-teal-600 mb-1">Réponse</p>
                                                <p class="text-xs text-gray-600 leading-relaxed">{{ $msg->answer }}</p>
                                            </div>
                                        @else
                                            <div class="mt-1 pt-3 border-t border-dashed border-gray-200">
                                                <p class="text-xs text-gray-400 italic">
                                                    Pas encore de réponse — nos instructeurs vous répondront très prochainement.
                                                </p>
                                            </div>
                                        @endif

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                {{-- ── Right: sidebar ── --}}
                <div class="flex flex-col gap-4">

                    {{-- Instructors --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Vos instructeurs</p>
                        <div class="flex flex-col gap-4">

                            {{-- Cyrille --}}
                            <div class="flex items-start gap-3">
                                <img src="{{ asset('guest/img/coaches/cyrille.webp') }}"
                                     alt="Cyrille PESCHER"
                                     class="w-14 h-14 rounded-2xl object-cover object-top border border-gray-100 shadow-sm shrink-0">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Cyrille PESCHER</p>
                                    <p class="text-xs text-teal-600 font-semibold mb-1">Formateur & Instructeur Pilates</p>
                                    <p class="text-xs text-gray-400 leading-relaxed">
                                        Expert de la méthode Pilates, passionné par la transmission et le mouvement juste.
                                    </p>
                                </div>
                            </div>

                            <div class="border-t border-dashed border-gray-100"></div>

                            {{-- Saïda --}}
                            <div class="flex items-start gap-3">
                                <img src="{{ asset('guest/img/coaches/saida.webp') }}"
                                     alt="Saïda SOLA"
                                     class="w-14 h-14 rounded-2xl object-cover object-top border border-gray-100 shadow-sm shrink-0">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Saïda SOLA</p>
                                    <p class="text-xs text-teal-600 font-semibold mb-1">Instructrice Pilates</p>
                                    <p class="text-xs text-gray-400 leading-relaxed">
                                        Instructrice certifiée, elle guide avec bienveillance et précision à chaque séance.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Response time --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Infos pratiques</p>
                        <ul class="flex flex-col gap-3">
                            <li class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold">Délai de réponse</p>
                                    <p class="text-sm font-bold text-gray-800">Sous 24 à 48h</p>
                                </div>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold">Email direct</p>
                                    <p class="text-sm font-bold text-gray-800">contact@referencepilates.com</p>
                                </div>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold">Téléphone</p>
                                    <p class="text-sm font-bold text-gray-800">06.61.87.98.70</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-layouts.client>
