@props(['title' => __('Confirmer le mot de passe'), 'content' => __('Pour votre sécurité, veuillez confirmer votre mot de passe pour continuer.'), 'button' => __('Confirmer')])

@php
    $confirmableId = md5($attributes->wire('then'));
@endphp

<span
    {{ $attributes->wire('then') }}
    x-data
    x-ref="span"
    x-on:click="$wire.startConfirmingPassword('{{ $confirmableId }}')"
    x-on:password-confirmed.window="setTimeout(() => $event.detail.id === '{{ $confirmableId }}' && $refs.span.dispatchEvent(new CustomEvent('then', { bubbles: false })), 250);"
>
    {{ $slot }}
</span>

@once
    <x-dialog-modal wire:model.live="confirmingPassword">
        <x-slot name="title">
            <span class="rp-heading" style="font-size:15px;letter-spacing:0.06em;">{{ $title }}</span>
        </x-slot>

        <x-slot name="content">
            <p class="rp-body-text">{{ $content }}</p>

            <div class="mt-5" x-data="{}" x-on:confirming-password.window="setTimeout(() => $refs.confirmable_password.focus(), 250)">
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                    {{ __('Mot de passe') }}
                </label>
                <input type="password"
                       placeholder="••••••••••"
                       x-ref="confirmable_password"
                       wire:model.live="confirmablePassword"
                       wire:keydown.enter="confirmPassword"
                       class="block w-full text-sm py-3 px-4 border border-gray-200 rounded-xl
                          text-gray-700 placeholder-gray-400 bg-white focus:outline-none
                          focus:ring-2 focus:ring-teal-400 focus:border-transparent
                          transition-colors duration-150"/>

                <x-input-error for="confirmable_password" class="mt-2" />
            </div>
        </x-slot>

        <x-slot name="footer">
            <button type="button"
                    wire:click="stopConfirmingPassword"
                    wire:loading.attr="disabled"
                    class="flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-gray-600
                       bg-white border border-gray-200 hover:bg-gray-50 rounded-xl
                       transition-colors duration-150">
                {{ __('Annuler') }}
            </button>

            <button type="button"
                    dusk="confirm-password-button"
                    wire:click="confirmPassword"
                    wire:loading.attr="disabled"
                    class="rp-btn rp-btn--teal ml-3" style="padding:10px 24px;">
                <span class="rp-btn__main" style="font-size:11px;">{{ $button }}</span>
            </button>
        </x-slot>
    </x-dialog-modal>
@endonce
