<div {{ $attributes->merge(['class' => 'bg-white rounded-md p-8']) }}>
    <x-section-title>
        <x-slot name="title">{{ $title }}</x-slot>
        <x-slot name="description">{{ $description }}</x-slot>
    </x-section-title>

    <div class="w-full">
        <div class="pt-4 sm:p-6 bg-white sm:rounded-lg mt-6 border">
            {{ $content }}
        </div>
    </div>
</div>
