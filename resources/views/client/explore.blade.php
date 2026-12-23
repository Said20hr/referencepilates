<x-layouts.client>
    <x-includes.clients.slideshow />
    <div class="container pb-40">
        {{-- Categories--}}
        @if($categories->count() > 0)
        <section class="py-6 container">
            <div class="my-6 flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-purple-900"> {{__('Catégories')}} </h2>
                </div>
            </div>
            <div class="relative -mt-3" uk-slider="finite: true">
                <div class="uk-slider-container px-1 py-3">
                    <ul
                        class="uk-slider-items uk-child-width-1-4@m uk-child-width-1-3@s uk-child-width-1-2 uk-grid-small uk-grid">
                        @foreach($categories as $category)
                        <li>
                            <a href="{{route('dashboard.category.video',$category->id )}}">
                                <div class="rounded-md overflow-hidden relative w-full aspect-square" style="background:linear-gradient(135deg,#3f7d74,#2f5f58);">
                                    <img src="{{asset('storage/'.$category->picture)}}" aria-hidden="true"
                                        class="absolute inset-0 w-full h-full object-cover scale-110 blur-2xl opacity-60" alt="">
                                    <div
                                        class="absolute w-full h-2/5 -bottom-6 bg-gradient-to-b from-transparent to-purple-800 z-10">
                                    </div>
                                    <img src="{{asset('storage/'.$category->picture)}}"
                                        class="absolute w-full h-full object-contain overly" alt="">
                                    <div class="absolute bottom-0 w-full p-2 text-white z-20 font-semibold text-lg">
                                        {{$category->name}} </div>
                                </div>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <a class="absolute bg-white top-16 flex items-center justify-center p-2 -left-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 dark:text-white"
                    href="#" uk-slider-item="previous"> <i class="icon-feather-chevron-left"></i></a>
                <a class="absolute bg-white top-16 flex items-center justify-center p-2 -right-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 dark:text-white"
                    href="#" uk-slider-item="next"> <i class="icon-feather-chevron-right"></i></a>
            </div>
        </section>
        <div class="divide my-3 border-b border-gray-300"></div>
        @endif

        {{-- Last videos--}}
        @if($last_videos->count() > 0)
        <section class="py-7 container">
            <div class="sm:my-2 flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-purple-900"> {{__('Nouvelles vidéos')}} </h2>
                </div>
                <a href="{{route('dashboard.courses.index')}}" class="text-blue-500 sm:block hidden">{{__('Voir Plus')}}
                </a>
            </div>
            <div uk-toggle="cls: p-0 ; mode: media; media: 640">
                <div class="relative -mx-1" uk-slider="finite: true">
                    <div class="uk-slider-container md:px-1 px-6 py-3">
                        <ul class="uk-slider-items uk-child-width-1-3@m uk-child-width-1-2 uk-grid-small uk-grid">
                            @foreach($last_videos as $video)
                            <li class="h-100">
                                <div
                                    class="c-card block bg-white shadow-md hover:shadow-xl rounded-2xl overflow-hidden">
                                    <div class="relative pb-48 overflow-hidden">
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover"
                                            src="{{asset('storage/'.$video->image)}}" alt="{{$video->name}}">
                                        <div
                                            class="absolute bg-violet-200 font-semibold px-6 py-1 rounded-xl text-violet-600 text-xs top-6 left-6 flex items-center ">
                                            <ion-icon name="rocket-outline"
                                                class="mr-1 text-violet-600 text-lg uppercase"></ion-icon>
                                            NOUVEAU
                                        </div>
                                    </div>
                                    <div class="flex-wrap flex-column justify-center px-4 ">
                                        <div class="h-20 rounded-md">
                                            <h2 class="mb-1 font-bold">{{$video->title}}</h2>
                                            <p class="mb-3 text-gray-500 text-sm">{{
                                                \Illuminate\Support\Str::words($video->excerpt, 10 ) }}
                                            </p>
                                        </div>
                                        <div>
                                            <div class="flex items-center text-xs text-gray-700">
                                                <span class="flex items-center mr-2">
                                                    <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i>
                                                    {{$video->level ?? 'Débutant'}}
                                                </span>
                                                <span class="flex items-center">
                                                    <i class="far fa-clock fa-fw mr-1 text-gray-900"></i>
                                                    {{$video->duration}}
                                                </span>
                                            </div>
                                            <div class="flex justify-between">
                                                <div class="flex items-center text-sm text-gray-600">
                                                    @if($video->rating())
                                                    <span
                                                        class="mr-1 text-xs font-semibold">{{$video->rating()."+"}}</span>
                                                    @endif
                                                    @if($video->rating())
                                                    @for($i=0;$i<$video->rating();$i++)
                                                        <i class="fa fa-star text-yellow-300 mr-1"></i>
                                                        @endfor
                                                        @for($i=0;$i<5-$video->rating();$i++)
                                                            <i class="fa fa-star text-gray-400 mr-1"></i>
                                                            @endfor
                                                            @endif
                                                </div>

                                                <a href="{{route('dashboard.course.watch',$video->slug)}}" class="btn bg-purple-700 hover:bg-purple-800 hover:shadow hover:text-white rounded-lg transition font-semibold text-white mb-3">{{__("Regarder")}}</a>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <div class="divide my-3 border-b border-gray-300"></div>
        @endif

        {{-- Seen videos--}}
        @if($seen_videos->count() > 0)
        <section class="py-7 container">
            <div class="sm:my-2 flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-purple-900"> {{__('Ma liste de visionnage')}} </h2>
                </div>
            </div>
            <div uk-toggle="cls: p-0 ; mode: media; media: 640">
                <div class="relative -mx-1" uk-slider="finite: true">
                    <div class="uk-slider-container md:px-1 px-6 py-3">
                        <ul class="uk-slider-items uk-child-width-1-3@m uk-child-width-1-2 uk-grid-small uk-grid">
                            @foreach($seen_videos as $video)
                            <li class="">
                                <div class="c-card block bg-white shadow-md rounded-xl overflow-hidden border">
                                    <div class="relative pb-48 overflow-hidden">
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover grayscale bg-gray-200 bg-opacity-40"
                                            src="{{asset('storage/'.$video->image)}}" alt="{{$video->name}}">
                                        <div
                                            class="absolute bg-emerald-200 font-semibold px-4 py-1 rounded-full text-emerald-500 text-xs top-6 left-6 flex items-center ">
                                            <ion-icon name="checkmark-circle" class="mr-1 text-emerald-500 text-xl">
                                            </ion-icon> VUE
                                        </div>
                                    </div>

                                </div>
                                <div class="flex-wrap flex-column justify-end px-3">
                                    <div class="h-20 rounded-md">
                                        <h2 class="mb-1 font-bold">{{$video->title}}</h2>
                                        <p class="mb-2 text-gray-500 text-sm">{{ \Illuminate\Support\Str::words($video->excerpt, 10 ) }}</p>
                                    </div>
                                    <div class="flex items-center justify-start text-sm text-gray-700 mb-2">
                                    <span class="flex items-center mr-4">
                                        <i class="far fa-clock fa-fw mr-1 text-gray-900"></i> {{$video->duration}}
                                    </span>
                                        <span class="flex items-center">
                                        <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i> {{$video->level ?? 'Débutant'}}
                                    </span>
                                    </div>
                                    <div>
                                        <div class="flex justify-between items-end mb-4">
                                            <div class="block">
                                                <div>
                                                    @if($video->rating())
                                                        <span class="mr-2 text-sm font-bold">{{$video->rating().".0"}}</span>
                                                    @endif
                                                    @if($video->rating())
                                                        @for($i=0;$i<$video->rating();$i++)
                                                            <i class="fa fa-star text-yellow-300"></i>
                                                        @endfor
                                                        @for($i=0;$i<5-$video->rating();$i++)
                                                            <i class="fa fa-star text-gray-400"></i>
                                                        @endfor
                                                    @endif
                                                </div>
                                            </div>
                                            <a href="{{route('dashboard.course.watch',$video->slug)}}"
                                               class="btn bg-purple-700 hover:bg-purple-800 hover:shadow hover:text-white rounded-lg
                                           transition font-semibold text-white">{{__("Regarder")}}</a>

                                        </div>

                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        <a class="absolute bg-purple-300 top-40 flex items-center justify-center p-2 left-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800  text-white"
                            href="#" uk-slider-item="previous">
                            <ion-icon name="chevron-back-outline"></ion-icon>
                        </a>
                        <a class="absolute bg-purple-300 top-40 flex items-center justify-center p-2 right-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 text-white"
                            href="#" uk-slider-item="next">
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <div class="divide my-3 border-b border-gray-300"></div>
        @endif
        {{-- Recommended videos
        <section class="py-7 container">
            <div class="sm:my-2 flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-purple-900"> {{__('Vidéos recommandées')}} </h2>
                </div>
                <a href="{{route('dashboard.courses.index')}}" class="text-blue-500 sm:block hidden">{{__('Voir Plus')}}
                </a>
            </div>
            <div uk-toggle="cls: p-0 ; mode: media; media: 640">
                <div class="relative -mx-1" uk-slider="finite: true">
                    <div class="uk-slider-container md:px-1 px-6 py-3">
                        <ul class="uk-slider-items uk-child-width-1-3@m uk-child-width-1-2 uk-grid-small uk-grid">
                            <li>
                                <div class="c-card block bg-white shadow-md rounded-xl overflow-hidden">
                                    <div class="relative pb-48 overflow-hidden">
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover"
                                            src="{{asset('clients/')}}/assets/images/episodes/saida.jpg" alt="">
                                    </div>
                                    <div class="px-4">
                                        <h2 class=" mb-2  font-bold">Cours de Pilate 101 : Travail des jambes de la
                                            semaine.</h2>
                                        <h6 class="text-sm my-2">Saïda</h6>
                                    </div>
                                    <div class="px-4 flex items-center text-xs text-gray-700">
                                        <span class="flex items-center mr-2">
                                            <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i> Débutant
                                        </span>
                                        <span class="flex items-center">
                                            <i class="far fa-clock fa-fw mr-1 text-gray-900"></i> 30 Min
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <div class="px-4 py-3 flex items-center text-sm text-gray-600">
                                            <span class="mr-1 text-xs font-semibold">{{$video->rating()."+"}}</span>

                                        </div>
                                        <button
                                            class="btn bg-purple-700 hover:bg-purple-800 hover:shadow rounded-lg transition font-semibold text-white m-3">{{__("Regarder")}}</button>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="c-card block bg-white shadow-md rounded-xl overflow-hidden">
                                    <div class="relative pb-48 overflow-hidden">
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover"
                                            src="{{asset('clients/')}}/assets/images/episodes/saida.jpg" alt="">
                                    </div>
                                    <div class="px-4">
                                        <h2 class=" mb-2  font-bold">Cours de Pilate 101 : Travail des jambes de la
                                            semaine.</h2>
                                        <h6 class="text-sm my-2">Saïda</h6>
                                    </div>
                                    <div class="px-4 flex items-center text-xs text-gray-700">
                                        <span class="flex items-center mr-2">
                                            <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i> Débutant
                                        </span>
                                        <span class="flex items-center">
                                            <i class="far fa-clock fa-fw mr-1 text-gray-900"></i> 30 Min
                                        </span>
                                    </div>
                                    <div class="flex justify-between">

                                        <div class="px-4 py-3 flex items-center text-sm text-gray-600">
                                            <span class="mr-1 text-xs font-semibold">{{$video->rating()."+"}}</span>
                                            @if($video->rating())
                                            @for($i=0;$i<$video->rating();$i++)
                                                <i class="fa fa-star text-yellow-300 mr-1"></i>
                                                @endfor
                                                @for($i=0;$i<5-$video->rating();$i++)
                                                    <i class="fa fa-star text-gray-400 mr-1"></i>
                                                    @endfor
                                                    @endif
                                        </div>
                                        <button
                                            class="btn bg-purple-700 hover:bg-purple-800 hover:shadow rounded-lg transition font-semibold text-white m-3">{{__("Regarder")}}</button>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="c-card block bg-white shadow-md rounded-xl overflow-hidden">
                                    <div class="relative pb-48 overflow-hidden">
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover"
                                            src="{{asset('clients/')}}/assets/images/episodes/saida.jpg" alt="">
                                    </div>
                                    <div class="px-4">
                                        <h2 class=" mb-2  font-bold">Cours de Pilate 101 : Travail des jambes de la
                                            semaine.</h2>
                                        <h6 class="text-sm my-2">Saïda</h6>
                                    </div>
                                    <div class="px-4 flex items-center text-xs text-gray-700">
                                        <span class="flex items-center mr-2">
                                            <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i> Débutant
                                        </span>
                                        <span class="flex items-center">
                                            <i class="far fa-clock fa-fw mr-1 text-gray-900"></i> 30 Min
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <div class="px-4 py-3 flex items-center text-sm text-gray-600">
                                            <span class="mr-1 text-xs font-semibold">{{$video->rating()."+"}}</span>
                                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-gray-400">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <button
                                            class="btn bg-purple-700 hover:bg-purple-800 hover:shadow rounded-lg transition font-semibold text-white m-3">{{__("Regarder")}}</button>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="c-card block bg-white shadow-md rounded-xl overflow-hidden">
                                    <div class="relative pb-48 overflow-hidden">
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover"
                                            src="{{asset('clients/')}}/assets/images/episodes/saida3.jpg" alt="">
                                    </div>
                                    <div class="px-4">
                                        <h2 class=" mb-2  font-bold">Cours de Pilate 101 : Travail des jambes de la
                                            semaine.</h2>
                                        <h6 class="text-sm my-2">Saïda</h6>
                                    </div>
                                    <div class="px-4 flex items-center text-xs text-gray-700">
                                        <span class="flex items-center mr-2">
                                            <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i> Débutant
                                        </span>
                                        <span class="flex items-center">
                                            <i class="far fa-clock fa-fw mr-1 text-gray-900"></i> 30 Min
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <div class="px-4 py-3 flex items-center text-sm text-gray-600">
                                            <span class="mr-1 text-xs font-semibold">{{$video->rating()."+"}}</span>
                                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-gray-400">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <button
                                            class="btn bg-purple-700 hover:bg-purple-800 hover:shadow rounded-lg transition font-semibold text-white m-3">{{__("Regarder")}}</button>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div
                                    class="c-card block bg-white shadow-md rounded-xl overflow-hidden uk-transition-toggle">
                                    <div class="card-media relative pb-48 overflow-hidden">
                                        <div class="card-media-overly"></div>
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover"
                                            src="{{asset('clients/')}}/assets/images/episodes/saida2.jpg" alt="">
                                        <span class="icon-play"></span>
                                    </div>
                                    <div class="px-4">
                                        <h2 class=" mb-2  font-bold">Cours de Pilate 101 : Travail des jambes de la
                                            semaine.</h2>
                                        <h6 class="text-sm my-2">Saïda</h6>
                                    </div>
                                    <div class="px-4 flex items-center text-xs text-gray-700">
                                        <span class="flex items-center mr-2">
                                            <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i> Débutant
                                        </span>
                                        <span class="flex items-center">
                                            <i class="far fa-clock fa-fw mr-1 text-gray-900"></i> 30 Min
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <div class="px-4 py-3 flex items-center text-sm text-gray-600">
                                            <span class="mr-1 text-xs font-semibold">{{$video->rating()."+"}}</span>
                                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-gray-400">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <button
                                            class="btn bg-purple-700 hover:bg-purple-800 hover:shadow rounded-lg transition font-semibold text-white m-3">{{__("Regarder")}}</button>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="c-card block bg-white shadow-md rounded-xl overflow-hidden">
                                    <div class="relative pb-48 overflow-hidden">
                                        <div class="card-media-overly"></div>
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover"
                                            src="{{asset('clients/')}}/assets/images/episodes/saida.jpg" alt="">
                                    </div>
                                    <div class="px-4">
                                        <h2 class="mb-2 font-bold">Cours de Pilate 101 : Travail des jambes de la
                                            semaine.</h2>
                                        <h6 class="text-sm my-2">Saïda</h6>
                                    </div>
                                    <div class="px-4 flex items-center text-xs text-gray-700">
                                        <span class="flex items-center mr-2">
                                            <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i> Débutant
                                        </span>
                                        <span class="flex items-center">
                                            <i class="far fa-clock fa-fw mr-1 text-gray-900"></i> 30 Min
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <div class="px-4 py-3 flex items-center text-sm text-gray-600">
                                            <span class="mr-1 text-xs font-semibold">{{$video->rating()."+"}}</span>
                                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-gray-400">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <button
                                            class="btn bg-purple-700 hover:bg-purple-800 hover:shadow rounded-lg transition font-semibold text-white m-3">{{__("Regarder")}}</button>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a href="{{route('dashboard.course.watch',1)}}"
                                    class="c-card block bg-white shadow-md rounded-xl overflow-hidden">
                                    <div class="relative pb-48 overflow-hidden">
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover"
                                            src="{{asset('clients/')}}/assets/images/episodes/saida3.jpg" alt="">
                                    </div>
                                    <div class="px-4">
                                        <h2 class=" mb-2  font-bold">Cours de Pilate 101 : Travail des jambes de la
                                            semaine.</h2>
                                        <h6 class="text-sm my-2">Saïda</h6>
                                    </div>
                                    <div class="px-4 flex items-center text-xs text-gray-700">
                                        <span class="flex items-center mr-2">
                                            <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i> Débutant
                                        </span>
                                        <span class="flex items-center">
                                            <i class="far fa-clock fa-fw mr-1 text-gray-900"></i> 30 Min
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <div class="px-4 py-3 flex items-center text-sm text-gray-600">
                                            <span class="mr-1 text-xs font-semibold">{{$video->rating()."+"}}</span>
                                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-gray-400">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <button
                                            class="btn bg-purple-700 hover:bg-purple-800 hover:shadow rounded-lg transition font-semibold text-white m-3">{{__("Regarder")}}</button>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('dashboard.course.watch',1)}}"
                                    class="c-card block bg-white shadow-md rounded-xl overflow-hidden">
                                    <div class="relative pb-48 overflow-hidden">
                                        <img class="absolute inset-0 h-full w-full rounded-3xl p-3 object-cover"
                                            src="{{asset('clients/')}}/assets/images/episodes/saida.jpg" alt="">
                                    </div>
                                    <div class="px-4">
                                        <h2 class=" mb-2  font-bold">Cours de Pilate 101 : Travail des jambes de la
                                            semaine.</h2>
                                        <h6 class="text-sm my-2">Saïda</h6>
                                    </div>
                                    <div class="px-4 flex items-center text-xs text-gray-700">
                                        <span class="flex items-center mr-2">
                                            <i class="far fa-address-card fa-fw text-gray-900 mr-1"></i> Débutant
                                        </span>
                                        <span class="flex items-center">
                                            <i class="far fa-clock fa-fw mr-1 text-gray-900"></i> 30 Min
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <div class="px-4 py-3 flex items-center text-sm text-gray-600">
                                            <span class="mr-1 text-xs font-semibold">{{$video->rating()."+"}}</span>
                                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-yellow-500">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 fill-current text-gray-400">
                                                <path
                                                    d="M8.128 19.825a1.586 1.586 0 0 1-1.643-.117 1.543 1.543 0 0 1-.53-.662 1.515 1.515 0 0 1-.096-.837l.736-4.247-3.13-3a1.514 1.514 0 0 1-.39-1.569c.09-.271.254-.513.475-.698.22-.185.49-.306.776-.35L8.66 7.73l1.925-3.862c.128-.26.328-.48.577-.633a1.584 1.584 0 0 1 1.662 0c.25.153.45.373.577.633l1.925 3.847 4.334.615c.29.042.562.162.785.348.224.186.39.43.48.704a1.514 1.514 0 0 1-.404 1.58l-3.13 3 .736 4.247c.047.282.014.572-.096.837-.111.265-.294.494-.53.662a1.582 1.582 0 0 1-1.643.117l-3.865-2-3.865 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <button
                                            class="btn bg-purple-700 hover:bg-purple-800 hover:shadow rounded-lg transition font-semibold text-white m-3">{{__("Regarder")}}</button>
                                    </div>
                                </a>
                            </li>
                        </ul>
                        <a class="absolute bg-purple-300 top-40 flex items-center justify-center p-2 left-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800  text-white"
                            href="#" uk-slider-item="previous">
                            <ion-icon name="chevron-back-outline"></ion-icon>
                        </a>
                        <a class="absolute bg-purple-300 top-40 flex items-center justify-center p-2 right-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 text-white"
                            href="#" uk-slider-item="next">
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>
                    </div>
                </div>
            </div>
        </section>--}}
    </div>
</x-layouts.client>