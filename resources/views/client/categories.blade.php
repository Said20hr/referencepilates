<x-layouts.client title_page="Espace client | Catégories des vidéos ">

    <div class="md:p-6 py-12 px-12 bg-white rounded-md shadow lg:mt-10 mt-6 min-h-screen">

        <h3 class="md:text-2xl text-xl mt-4 mb-1 font-bold"> Nos Catégories </h3>
        <p class="mb-8"> Choisissez votre Catégorie préférée</p>

        <div class="grid lg:grid-cols-2 md:grid-cols-2 md:gap-4 gap-2 -m-3 py-6 px-6">
            @foreach($categories as $category)
                <a href="{{url('dashboard/courses#',$category->slug)}}">
                <div class="hover:bg-gray-100 flex items-start px-3 py-2 rounded-lg space-x-3">
                    <ion-icon name="play-outline"
                              class="text-3xl text-white
                              {{$category->parent ? 'from-green-600 to-green-400' : "from-purple-500 to-purple-400"}}



                               bg-gradient-to-tl p-2 rounded-md md hydrated"
                              role="img" aria-label="logo angular"></ion-icon>
                    <div>
                        <h3 class="font-semibold text-lg">{{$category->name}}</h3>
                        <div class="flex space-x-2 items-center text-sm pt-0.5">
                            <div> {{$category->videos()->count()}} Vidéo(s)</div>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

    </div>

</x-layouts.client>


