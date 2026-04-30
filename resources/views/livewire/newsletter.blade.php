<div class="mt-4">
    <div x-data="{ visible: {{ session()->has('subscribed') ? 'false' : 'true' }} }"
         x-init="@this.on('subscribed', () => { visible = false })">

        {{-- Form --}}
        <form wire:submit="submit"
              x-show="visible"
              x-transition:leave="transition ease-in duration-500"
              x-transition:leave-start="opacity-100 translate-y-0"
              x-transition:leave-end="opacity-0 -translate-y-2"
              x-data="{
                  submitted: false,
                  formTime: null,
                  init() { this.formTime = Date.now() / 1000; $wire.set('formTime', this.formTime); }
              }">
            @csrf

            {{-- Honeypot --}}
            <div style="display:none;" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off" value="">
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input
                        wire:model.live="email"
                        type="email"
                        placeholder="votre@email.com"
                        aria-label="Votre email"
                        autocomplete="email"
                        class="block w-full text-sm py-3 px-4 border border-white/20 rounded-lg bg-white/10
                               text-gray-800 placeholder-gray/80 focus:outline-none focus:ring-2
                               focus:ring-teal-400 focus:border-transparent transition-colors duration-150"/>
                </div>

                <button
                    type="submit"
                    :disabled="submitted"
                    @click="submitted = true; setTimeout(() => submitted = false, 6000)"
                    :class="submitted ? 'opacity-60 cursor-not-allowed' : 'hover:opacity-90'"
                    class="rp-btn rp-btn--teal shrink-0 transition-opacity duration-150">
                    <span wire:loading.remove wire:target="submit">
                        <span class="rp-btn__main" x-text="submitted ? 'Envoyé ✓' : 'S\'abonner'"></span>
                    </span>
                    <span wire:loading wire:target="submit">
                        <span class="rp-btn__main flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                            </svg>
                            Envoi…
                        </span>
                    </span>
                </button>
            </div>

            <x-input-error for="email" class="mt-2 text-red-300 text-xs"/>
        </form>

        {{-- Success message --}}
        <div x-show="!visible"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             style="display:none"
             class="flex items-center gap-2 px-4 py-3 rounded-lg bg-teal-500/20 border border-teal-400/30 text-teal-300 text-sm font-medium">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
            </svg>
            Vous êtes bien inscrit à notre newsletter !
        </div>

    </div>
</div>
