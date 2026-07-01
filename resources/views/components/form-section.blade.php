@props(['submit'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-md p-8']) }}>
    <x-section-title>
        <x-slot name="title">{{ $title }}</x-slot>
        <x-slot name="description">{{ $description }}</x-slot>
    </x-section-title>

    <div class="mt-2">
        <form wire:submit="{{ $submit }}">
            <div class="{{ isset($actions) ? 'sm:rounded-tl-md sm:rounded-tr-md' : 'sm:rounded-md' }}">
                <div class="w-full ">
                    {{ $form }}
                </div>
            </div>

            @if (isset($actions))
                <div class="my-5">
                    {{ $actions }}
                </div>
            @endif
        </form>
    </div>
</div>
