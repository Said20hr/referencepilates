<div>
    {{-- Success --}}
    <div x-data="{ show: false }"
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-500"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-init="@this.on('saved', () => { show = true; setTimeout(() => { show = false }, 4000) })"
         style="display:none"
         class="flex items-center gap-3 px-4 py-3.5 mb-6
                bg-teal-50 border border-teal-200 rounded-xl">
        <span class="shrink-0 w-7 h-7 rounded-lg bg-teal-100 flex items-center justify-center">
            <ion-icon name="checkmark-circle-outline" class="text-teal-600 text-base"></ion-icon>
        </span>
        <div>
            <p class="text-sm font-bold text-teal-700">Message envoyé avec succès !</p>
            <p class="text-xs text-teal-600 mt-0.5">Nous avons bien reçu votre message et vous répondrons très prochainement.</p>
        </div>
    </div>

    <form wire:submit="submit" class="flex flex-col gap-5">
        @csrf

        {{-- Name + Email --}}
        @if(Auth::check())
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Votre nom
                    </label>
                    <div class="flex items-center gap-2 px-4 py-3 bg-gray-100 border border-gray-200
                                rounded-xl text-sm text-gray-500 cursor-not-allowed">
                        <ion-icon name="person-outline" class="text-gray-400 text-base shrink-0"></ion-icon>
                        {{ auth()->user()->firstName }}
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Votre adresse email
                    </label>
                    <div class="flex items-center gap-2 px-4 py-3 bg-gray-100 border border-gray-200
                                rounded-xl text-sm text-gray-500 cursor-not-allowed">
                        <ion-icon name="mail-outline" class="text-gray-400 text-base shrink-0"></ion-icon>
                        {{ auth()->user()->email }}
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Votre nom
                    </label>
                    <input type="text"
                           wire:model.live="firstName"
                           placeholder="Ex : Marie Dupont"
                           required
                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                  text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                  transition-colors duration-150"/>
                    @error('firstName')
                    <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-500">
                        <ion-icon name="alert-circle-outline" class="text-sm shrink-0"></ion-icon>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                        Votre adresse email
                    </label>
                    <input type="email"
                           wire:model.live="email"
                           placeholder="Ex : marie@exemple.com"
                           required
                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                  text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                  transition-colors duration-150"/>
                    @error('email')
                    <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-500">
                        <ion-icon name="alert-circle-outline" class="text-sm shrink-0"></ion-icon>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
            </div>
        @endif

        {{-- Subject --}}
        <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                Objet de votre message
            </label>
            <input type="text"
                   wire:model.live="subject"
                   placeholder="Ex : Question sur les cours débutants"
                   required
                   class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                          text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                          focus:ring-2 focus:ring-teal-400 focus:border-transparent
                          transition-colors duration-150"/>
            @error('subject')
            <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-500">
                <ion-icon name="alert-circle-outline" class="text-sm shrink-0"></ion-icon>
                {{ $message }}
            </p>
            @enderror
        </div>

        {{-- Message --}}
        <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                Votre message
            </label>
            <textarea wire:model.live="question"
                      placeholder="Partagez-nous votre question, votre demande ou toute information utile… nous vous lisons avec attention."
                      rows="5"
                      required
                      class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                             text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                             focus:ring-2 focus:ring-teal-400 focus:border-transparent
                             transition-colors duration-150 resize-none"></textarea>
            @error('question')
            <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-500">
                <ion-icon name="alert-circle-outline" class="text-sm shrink-0"></ion-icon>
                {{ $message }}
            </p>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="rp-btn rp-btn--teal rp-btn--full w-full">
            <span wire:loading.remove wire:target="submit">
                <span class="rp-btn__main">Envoyer mon message</span>
                <span class="rp-btn__sub">Réponse garantie dans les plus brefs délais</span>
            </span>
            <span wire:loading wire:target="submit"
                  class="flex items-center justify-center gap-2 py-1">
                <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                </svg>
                <span class="text-sm font-semibold text-white">Envoi en cours…</span>
            </span>
        </button>

    </form>
</div>
