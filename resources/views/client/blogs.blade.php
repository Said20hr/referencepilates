<x-layouts.client>
    <div class="container-fluid lg:px-16 xl:px-16 px-6 xl:pt-32 pt-24 pb-20 bg-gradient-to-b from-violet-50 md:from-violet-50 min-h-screen">
        <div class="xl:text-4xl lg:text-4xl text-2xl font-semibold text-purple-900 mb-4"> {{ __('Articles')}} </div>
        @livewire('article.index')
    </div>
</x-layouts.client>

