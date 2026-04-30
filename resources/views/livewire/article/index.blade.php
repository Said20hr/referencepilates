<div class="">
    <div class="flex flex-wrap">
        <a href="#" class="px-4 mb-4 hover:bg-purple-500 duration-300 hover:text-white py-2 self-center border border-primary mr-4 rounded-lg
                     {{$category == null ? 'bg-purple-700 text-white' : 'text-purple-900'}}"
           wire:click="filterBycategory('all')"> {{__('Tous les articles')}} </a>

        @foreach($categories as $cate)
            @if($category)
            <a href="#" wire:click="filterBycategory('{{ $cate->id }}')"
               class="{{$cate->id == $category->id ? 'bg-purple-700 text-white' : 'violet-800'}} px-4 mb-4 hover:bg-purple-500 duration-300 hover:text-white py-2 self-center border border-primary mr-4 rounded-lg">
                {{$cate->name}}
            </a>
            @else
                <a href="#{{$cate->slug}}"
                   class="px-4 mb-4 hover:bg-purple-500 duration-300 hover:text-white py-2 self-center border border-primary mr-5 rounded-lg text-purple-900"
                   wire:click="filterBycategory('{{ $cate->id }}')">
                    {{$cate->name}}
                </a>
            @endif
        @endforeach
    </div>


        <div class="lg:flex lg:space-x-4 lg:-mx-4 mt-6">
            <div class="lg:w-10/12">
                <div class="divide-y tube-card px-6 md:m-0 -mx-5 py-2">
                    @foreach($blogs as $blog)
                    <div class="md:flex md:space-x-6 py-5">
                        <a href="{{route('dashboard.blog.read',$blog->id)}}">
                            <div class="md:w-56 w-full h-36 overflow-hidden rounded-lg relative shadow-sm">
                                <img src="{{asset('storage/'.$blog->image)}}" alt="" class="w-full h-full absolute inset-0 object-cover">
                                @if($blog->category)
                                    <div class="absolute bg-blue-100 font-semibold px-2.5 py-1 rounded-full text-blue-500 text-xs top-2.5 left-2.5">
                                        {{$blog->category->name}}
                                    </div>
                                @endif
                            </div>
                        </a>
                        <div class="flex-1 md:pt-0 pt-4">
                            <a href="{{route('dashboard.blog.read',$blog->id)}}" class="text-lg font-semibold line-clamp-2 leading-8"> {{$blog->title}}</a>
                            <p class="line-clamp-2"> {{$blog->excerpt}} </p>
                            <div class="flex justify-start mt-2 py-1">
                                @foreach ($blog->tags as $tag)
                                    <span class="border py-1 px-3 mr-1 text-xs rounded-md font-semibold bg-gray-200 " ># {{ $tag->name }}</span>
                                @endforeach
                            </div>
                            <a href="{{route('dashboard.blog.read',$blog->id)}}" class="btn btn-primary rounded-lg px-4 hover:text-white ">{{__("lire l'article")}}</a>
                        </div>
                    </div>
                    @endforeach
                </div>
                    @if($blogs->count() < $recents->count())
                        <div class="flex justify-center mt-9">
                            <a wire:click="load" class="bg-gray-50 border hover:bg-gray-100 px-4 py-1.5 rounded-full text-sm cursor-pointer">Plus d'article ...</a>
                        </div>
                    @endif
            </div>
                    <!--  Sidebar  -->
                    <div class="lg:w-80 w-full">

                        <div class="space-y-5" uk-sticky="offset:22; bottom:true ; top:30 ; animation: uk-animation-slide-top-small">

                            <div class="tube-card p-6">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="text-lg -mb-0.5 font-semibold"> Publié récemment </h4>
                                    </div>
                                    <a href="#" class="text-blue-600">
                                        <ion-icon name="refresh" class="-mt-0.5 -mr-2 hover:bg-gray-100 p-1.5 rounded-full text-lg md hydrated" role="img" aria-label="refresh"></ion-icon>
                                    </a>
                                </div>
                                <ul>
                                    @foreach($recents as $recent)
                                    <li>
                                        <a href="{{route('dashboard.blog.read',$recent->id)}}" class="hover:bg-gray-50 rounded-md p-2 -mx-2 block">
                                            <h3 class="font-medium line-clamp-2">   {{$recent->title}}</h3>
                                            <div class="flex items-center my-auto text-xs space-x-1.5 mt-1.5">
                                              <div> {{$recent->created_at ? $recent->created_at->format('j F Y') : '-' }}</div>
                                           </div>
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @forelse ($tags as $tag)
                            <div class="mt-6">
                                <h4 class="text-lg mb-2 font-semibold"> Tags </h4>
                                <div class="flex flex-wrap font-medium gap-3" >
                                    <a href="#" wire:click="filterBytag('{{ $tag->id }}')" value="{{$tag->id}}" class="bg-white px-3.5 py-1.5 mr-1 rounded shadow text-sm"> {{ $tag->name }}</a>
                                </div>
                            </div>
                            @empty
                                <div class="mt-6"></div>
                            @endforelse
                        </div>

                    </div>

        </div>
</div>
