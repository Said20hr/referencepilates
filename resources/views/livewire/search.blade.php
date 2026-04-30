<div>
    <div class="header_search"><i class="uil-search-alt"></i>
        <input type="text" class="bg-gray-400" placeholder="Rechercher..." wire:model.live="query" wire:keydown.escape="resetData" wire:keydown.tab="resetData">
        @if(!empty($query))
            <div class="fixed top-0 bottom-0 left-0 right-0" wire:click="resetData"></div>
            <div class="absolute z-10 w-full bg-white rounded-md shadow-lg list-group mt-2">
                @if(!empty($videos))
                    @foreach($videos as $i => $video)
                        <a class="flex py-4 px-6 items-center rounded-md bg-white" href="{{  route('dashboard.courses.show', $video->slug) }}">
                            <img src="{{asset('storage/'.$video->image)}}" alt="" class="rounded-full mr-2 h-8 w-8">
                            <div class="list-name font-semibold"> {{ $video->title}}
                                @if($video->category)
                                    <span class="text-xs text-gray-600 mx-1"> {{ $video->category->name}}</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                @else
                    <div class="list-item"> La vidéo n'existe pas! </div>
                @endif
            </div>
        @endif
    </div>
</div>
