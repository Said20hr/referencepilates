<div class="flex justify-between">
    <div class="sm:px-0 border-b w-full pb-4">
        <h3 class="text-xl font-medium text-gray-900">{{ $title }}</h3>
        <p class="mt-2 text-lg text-gray-600">
            {{ $description }}
        </p>
    </div>
    <div class="px-4 sm:px-0 ">
        {{ $aside ?? '' }}
    </div>
</div>
