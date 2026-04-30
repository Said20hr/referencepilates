<div class="uk-position-relative uk-visible-toggle overflow-hidden" tabindex="-1" uk-slideshow="animation: left ;autoplay: true">
    <ul class="uk-slideshow-items rounded">
        <li>
            <div class="uk-position-cover">
                <div class="uk-inline">
                    <img src="{{asset('clients/')}}/assets/images/02.jpg" class="object-cover" alt="slider-1" uk-cover>
                </div>
            </div>
            <div class="container pl-20 relative h-full bg-black bg-opacity-70 pt-56">
                <div uk-slideshow-parallax="scale: 1,1,0.8" class="flex flex-col justify-start h-full w-full space-y-1 opacity-100">
                    <h1 uk-slideshow-parallax="y: 100,0,0" class="lg:text-5xl text-5xl text-white font-bold leading-snug"> {{_('Bienvenue '.auth()->user()->firstName.',')}}</h1>
                    <p uk-slideshow-parallax="y: 150,0,0" class="text-lg leading-relaxed text-gray-200 font-normal py-6">
                        {{__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam accumsan congue orci vitae scelerisque. sodales quis ac elit. Nullam accumsan congue orci vitae')}}
                        {{__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam accumsan congue orci vitae scelerisque. sodales quis ac elit. Nullam accumsan congue orci vitae')}}
                        {{__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam accumsan congue orci vitae scelerisque. sodales quis ac elit. Nullam accumsan congue orci vitae')}}
                    </p>
                    <a uk-slideshow-parallax="y: 200,0,50" href="{{route('dashboard.courses.index')}}" class="bg-opacity-90 uppercase font-semibold bg-violet-500 hover:bg-violet-700 hover:animate-pulse hover:text-gray-200 transition-all text-white py-2.5 rounded-md text-base text-center w-64">{{__('Commencer maintenant')}}</a>
                </div>
            </div>
        </li>
        <li>
            <div class="uk-position-cover">
                <div class="uk-inline">
                    <img src="{{asset('clients/')}}/assets/images/02.jpg" class="object-cover" alt="slider-1" uk-cover>
                </div>
            </div>
            <div class="container pl-20 relative h-full bg-black bg-opacity-70 pt-56">
                <div uk-slideshow-parallax="scale: 1,1,0.8" class="flex flex-col justify-start h-full w-full space-y-1 opacity-100">
                    <h1 uk-slideshow-parallax="y: 100,0,0" class="lg:text-4xl text-4xl text-white font-bold leading-snug">
                        {{_('Pratiquez le pilates avec les meilleurs professeurs')}}
                    </h1>
                    <p uk-slideshow-parallax="y: 150,0,0" class="text-lg leading-relaxed text-gray-200 font-normal py-6">
                        {{__("Des vidéos d'entraînement préenregistrées que vous pouvez diffuser n'importe où et n'importe quand. Créé par nos experts.")}}
                    </p>
                    <a uk-slideshow-parallax="y: 200,0,50" href="{{route('dashboard.courses.index')}}" class="bg-opacity-90 uppercase font-semibold bg-violet-500 hover:bg-violet-700 hover:animate-pulse hover:text-gray-200 transition-all text-white py-2.5 rounded-md text-base text-center w-64">{{__('Commencer maintenant')}}</a>

                </div>
            </div>
        </li>
    </ul>
    <ul class="uk-slideshow-nav uk-dotnav absolute bottom-0 left-0 m-7 lg:flex hidden"></ul>
</div>
