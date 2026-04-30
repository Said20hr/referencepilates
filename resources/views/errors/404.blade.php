<x-layouts.errors>
    <span id="blackOverlay" class="uk-overlay-default uk-position-cover bg-opacity-60 w-full bg-black z-20"></span>
    <section class="relative flex flex-col content-center items-center justify-center min-h-screen">
        <img class="absolute top-0 w-full h-full object-cover blur-sm" alt="" src="{{asset('guest/img/photo pour présentation Pilates.webp')}}" uk-svg>
        <div class="container relative z-30 mx-auto min-h-screen items-center  flex flex-wrap blur-none">
            <div class="w-full lg:w-8/12 px-4 mx-auto text-center ">
                <div class="text-center">
                    <img src="{{asset('assets/img/icons/bonjour.png')}}" class="w-32 mx-auto" alt="">
                    <h2 class="text-white font-bold xl:text-5xl lg:text-5xl text-3xl my-3 uppercase">Page non trouvé</h2>
                    <p class="lead my-7 text-gray-200 xl:text-2xl lg:text-2xl text-xl">
                        La page que vous tentez d’afficher n’existe pas ou une autre erreur s’est produite.
                        Vous pouvez revenir à la page d’accueil si vous le souhaitez.
                    </p>
                    <a href="{{url('/')}}" class="text-lg px-4 py-2 m-0 h-fit flex items-center bg-purple-800 rounded-lg active:animate-ping text-white w-fit mx-auto">
                        Retour à la page accueil
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.errors>
