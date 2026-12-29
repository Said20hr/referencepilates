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
         x-init="@this.on('saved', () => { show = true })"
         style="display:none" role="status"
         class="flex items-center gap-3 px-4 py-3.5 mb-6
                bg-teal-50 border border-teal-200 rounded-xl">
        <span class="shrink-0 w-7 h-7 rounded-lg bg-teal-100 flex items-center justify-center">
            <svg class="w-4 h-4 text-teal-700" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M4 10.5l4 4 8-9"/></svg>
        </span>
        <div>
            <p class="text-sm font-bold text-teal-700">Message envoyé avec succès !</p>
            <p class="text-xs text-teal-800 mt-0.5">Nous avons bien reçu votre message et vous répondrons très prochainement.</p>
        </div>
    </div>

    <form wire:submit="submit" class="flex flex-col gap-5">
        @csrf

        {{-- Name + Email --}}
        @if(Auth::check())
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-600 mb-2">
                        Votre nom
                    </label>
                    <div class="flex items-center gap-2 px-4 py-3 bg-gray-100 border border-gray-200
                                rounded-xl text-sm text-gray-600 cursor-not-allowed">
                        {{ auth()->user()->firstName }}
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-600 mb-2">
                        Votre adresse email
                    </label>
                    <div class="flex items-center gap-2 px-4 py-3 bg-gray-100 border border-gray-200
                                rounded-xl text-sm text-gray-600 cursor-not-allowed">
                        {{ auth()->user()->email }}
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="contact-firstName" class="block text-xs font-bold uppercase tracking-widest text-gray-600 mb-2">
                        Votre nom
                    </label>
                    <input type="text"
                           wire:model="firstName" id="contact-firstName" autocomplete="name" @error('firstName') aria-invalid="true" @enderror
                           placeholder="Ex : Marie Dupont"
                           required
                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                  text-gray-700 placeholder-gray-500 bg-white focus:outline-none
                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                  transition-colors duration-150"/>
                    @error('firstName')
                    <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-700">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
                <div>
                    <label for="contact-email" class="block text-xs font-bold uppercase tracking-widest text-gray-600 mb-2">
                        Votre adresse email
                    </label>
                    <input type="email"
                           wire:model="email" id="contact-email" autocomplete="email" @error('email') aria-invalid="true" @enderror
                           placeholder="Ex : marie@exemple.com"
                           required
                           class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                                  text-gray-700 placeholder-gray-500 bg-white focus:outline-none
                                  focus:ring-2 focus:ring-teal-400 focus:border-transparent
                                  transition-colors duration-150"/>
                    @error('email')
                    <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-700">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
            </div>
        @endif

        {{-- Subject --}}
        <div>
            <label for="contact-subject" class="block text-xs font-bold uppercase tracking-widest text-gray-600 mb-2">
                Objet de votre message
            </label>
            <input type="text"
                   wire:model="subject" id="contact-subject" @error('subject') aria-invalid="true" @enderror
                   placeholder="Ex : Question sur les cours débutants"
                   required
                   class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                          text-gray-700 placeholder-gray-500 bg-white focus:outline-none
                          focus:ring-2 focus:ring-teal-400 focus:border-transparent
                          transition-colors duration-150"/>
            @error('subject')
            <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-700">
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
            @enderror
        </div>

        {{-- Message --}}
        <div>
            <label for="contact-question" class="block text-xs font-bold uppercase tracking-widest text-gray-600 mb-2">
                Votre message
            </label>
            <textarea wire:model="question" id="contact-question" @error('question') aria-invalid="true" @enderror
                      placeholder="Partagez-nous votre question, votre demande ou toute information utile… nous vous lisons avec attention."
                      rows="5"
                      required
                      class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                             text-gray-700 placeholder-gray-500 bg-white focus:outline-none
                             focus:ring-2 focus:ring-teal-400 focus:border-transparent
                             transition-colors duration-150 resize-none"></textarea>
            @error('question')
            <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-700">
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="rp-btn rp-btn--teal rp-btn--full w-full">
            <span wire:loading.remove wire:target="submit" class="flex flex-col items-center">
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
