<x-layouts.errors>
    <span id="blackOverlay" class="uk-overlay-default uk-position-cover bg-opacity-60 w-full bg-black z-20"></span>
    <section class="relative flex flex-col content-center items-center justify-center min-h-screen">
        <img class="absolute top-0 w-full h-full object-cover blur-sm" alt="" src="{{asset('guest/img/photo pour présentation Pilates.webp')}}" uk-svg>
        <div class="container relative z-30 mx-auto min-h-screen items-center  flex flex-wrap blur-none">
            <div class="w-full lg:w-8/12 px-4 mx-auto text-center ">
                <div class="text-center">
                    <h2 class="text-white uppercase font-bold xl:text-5xl lg:text-5xl text-3xl my-6">Permission refusée. </h2>
                    <p class="leading-8 xl:text-xl lg:text-xl text-lg mb-6 mt-8 text-gray-200">
                        Vous n'êtes pas autorisé à voir le contenu de cette page ! <br>
                    </p>
                    <p class="leading-8 text-lg my-4 text-gray-400"> Merci de votre compréhension.</p>
                    <a href="{{url('/')}}" class="text-lg px-4 py-2 m-0 h-fit flex items-center bg-purple-800 rounded-lg active:animate-ping text-white w-fit mx-auto">
                        Retour à la page accueil
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.errors>


