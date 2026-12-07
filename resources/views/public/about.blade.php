<x-guest-layout>
    <!-- Hero -->
    <span id="blackOverlay"
        class="
   uk-overlay-default uk-position-cover bg-opacity-30 rounded-full w-1/2 blur right-0 left-0 translate-x-1/2 bg-black z-20"></span>
    <section class="relative flex flex-col content-center items-center justify-center h-600-px">
        <img class="absolute top-0 w-full h-full object-cover blur-sm" alt="unicef"
            src="{{asset('guest/img/haut de page.webp')}}">
        <div class="container relative z-30 mx-auto mt-28 ">
            <div class="items-center flex flex-wrap  blur-none">
                <div class="w-full lg:w-8/12 px-4 mx-auto text-center ">
                    <div class="">
                        <h1 class="font-bold text-7xl leading-snug text-white">
                            À propos de nous
                        </h1>
                        <p class="my-12 text-2xl text-white">
                            Pratiquez la méthode Pilate avec les meilleurs professeurs !
                        </p>
                        <div class="flex justify-center items-center gap-8 text-white">
                            <a href="{{route('login')}}"
                               class="bg-primary text-lg hover:text-white hover:no-underline rounded  px-6 py-2 m-0 h-fit">Commencer</a>
                            <a href="#my-video" class="text-lg px-4 py-2 m-0 h-fit flex items-center">
                                <div class="p-2 rounded-full bg-white text-primary w-fit mr-2 hover:scale-110 transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        viewBox="0 0 15.541 19.176">
                                        <g id="Play" transform="translate(-4.226 -2.412)">
                                            <path id="Vector"
                                                d="M0,17.57V.911A.909.909,0,0,1,1.4.145l13.022,8.33a.909.909,0,0,1,0,1.533L1.4,18.337A.909.909,0,0,1,0,17.57Z"
                                                transform="translate(4.58 2.759)" fill="#3d7b74" />
                                            <path id="Vector-2" data-name="Vector"
                                                d="M.705,17.918V1.228a.533.533,0,0,1,0-.061c0,.075,0,.012,0-.009.012-.042.023-.084.035-.124-.023.07-.007.012,0-.007S.783.97.8.942.823.912.832.9C.79.956.818.916.83.9.862.872.893.841.928.811.872.86.914.82.933.809L.991.773,1.041.748C1.109.71.989.762,1.057.741,1.1.729,1.144.715,1.188.705c.08-.021-.047-.007,0,0a.659.659,0,0,0,.068,0,.452.452,0,0,1,.056,0s.091.016.038,0L1.39.717a.839.839,0,0,1,.082.026c.061.019.012,0,0,0l.08.042A.247.247,0,0,1,1.575.8l.007,0,.1.063.525.335,2.048,1.31Q5.7,3.437,7.141,4.359q1.529.977,3.061,1.957L12.837,8q.784.5,1.57,1c.052.033.1.066.152.1l.035.021a.008.008,0,0,1,0,0l.052.035c-.054-.042,0,0,.009.012s.047.049.07.073.028.052,0,0c.009.016.021.03.03.047s.026.049.04.075.016.059,0-.007c.014.045.028.087.04.134a.433.433,0,0,1,.009.054c-.014-.089,0,0,0,.016s-.012.164,0,.07a.85.85,0,0,1-.03.134.334.334,0,0,1-.019.052c.023-.073.007-.014,0,0a.516.516,0,0,1-.035.061c-.007.009-.061.084-.012.021a1.417,1.417,0,0,1-.1.105c-.009.009-.052.042,0,0-.019.014-.03.021-.052.035,0,0,0,0,0,0a.214.214,0,0,1-.03.019l-1.2.764L10.95,12.373q-1.515.967-3.028,1.936L4.945,16.214q-1.164.745-2.327,1.488c-.347.223-.691.448-1.041.666-.038.023-.075.045-.115.066.059-.03.016-.007,0,0l-.07.021c-.023.007-.047.009-.07.016.063-.019.035,0,.009,0a1.362,1.362,0,0,1-.138,0c-.066,0,0,0,.012,0-.026,0-.054-.009-.08-.016S1,18.41,1.041,18.427s-.061-.033-.08-.045S.923,18.354.9,18.345c-.045-.021.054.054,0,0-.033-.033-.066-.063-.1-.1.049.054-.009-.016-.026-.04s-.026-.049-.04-.073-.014-.056,0,.007C.729,18.089.712,18.045.7,18c0-.019,0-.063,0,0a.321.321,0,0,0,0-.084.356.356,0,0,0-.352-.352A.359.359,0,0,0,0,17.918a1.262,1.262,0,0,0,1.931,1.069c.087-.054.173-.11.258-.166L3.9,17.728,6.649,15.97q1.557-1,3.117-1.995l2.841-1.816q.956-.612,1.915-1.226l.4-.255a1.365,1.365,0,0,0,.34-.3,1.279,1.279,0,0,0,.155-1.348,1.511,1.511,0,0,0-.6-.6L14.25,8.07,12.108,6.7,9.152,4.807Q7.6,3.816,6.047,2.822L3.452,1.163,2.034.255A1.366,1.366,0,0,0,.973.03,1.283,1.283,0,0,0,0,1.3V17.923a.356.356,0,0,0,.352.352A.367.367,0,0,0,.705,17.918Z"
                                                transform="translate(4.226 2.412)" fill="#3d7b74" />
                                        </g>
                                    </svg>
                                </div>
                                Regarder vidéo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="bg-principal pt-20">
        <!-- Description -->
        <section class="relative py-4">
            <div class="container mx-auto px-6">
                <div class="w-full mx-auto pb-16 mt-4 text-black">
                </div>
                <div class="items-start flex flex-wrap w-11/12 mx-auto">
                    <div class="w-full md:w-6/12 md:pr-10 lg:pr-10 pb-12">
                        <div class=" rounded-lg flex justify-start">
                            <video id="my-video" class="video-js object-cover rounded-xl shadow" controls autoplay preload="auto"
                                width="600" height="400" poster="{{asset('guest/img/young.jpg')}}" data-setup="{}">
                                <source src="{{asset('guest/img/Connect Home_3.mp4')}}" type="video/mp4" />
                            </video>
                        </div>
                    </div>
                    <div class="w-full md:w-6/12 flex flex-col">
                        <h3 class="lg:text-5xl text-3xl text-center lg:text-start font-bold leading-snug mb-10">
                            Notre expérience est à votre service.
                        </h3>
                        <div class="mb-10">
                            <p class="text-xl lg:text-lg pt-0 text-center lg:text-start leading-relaxed text-blueGray-700">Nous avons à cœur de
                                vous partager nos compétences et nos conseils pour développer votre pratique du Pilate.
                                Fort de notre expérience, nos cours sont accessibles pour les débutants et les confirmés
                                où que vous soyez.</p>
                        </div>
                        <div class="w-full flex justify-center md:justify-start lg:justify-start items-end lg:my-5 mb-5 mt-2">
                            <a href="" class="bg-primary rounded-lg text-white px-8 py-3 text-xl font-semibold">Démarrez
                                maintenant</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Testimony -->
        <section class="py-4">
            <div class="container mx-auto px-10">
                <div class="flex flex-wrap items-center mt-12">
                    <div class="w-full text-center lg:px-8 lg:w-1/4 md:w-1/2 md:px-3">
                        <div
                            class="relative flex flex-col min-w-0 break-words bg-white w-full mb-8 shadow-lg rounded-xl h-80">
                            <div class="px-4 py-5 flex-auto">
                                <div
                                    class="text-center inline-flex items-center justify-center mb-5 rounded-full bg-purple-500 p-3 h-32 w-32">

                                </div>
                                <h6 class="font-semibold lg:text-base text-xl">Professionnelle</h6>
                                <p class="mt-5 mb-4 lg:text-base text-lg text-blueGray-500">
                                    Vos accès sont sécurisés
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="w-full text-center lg:px-8 lg:w-1/4 md:w-1/2 md:px-3">
                        <div
                            class="relative flex flex-col min-w-0 break-words bg-white w-full mb-8 shadow-lg rounded-xl h-80">
                            <div class="px-4 py-5 flex-auto">
                                <div
                                    class="text-center inline-flex items-center justify-center mb-5 rounded-full bg-pink-500 p-3 h-32 w-32">

                                </div>
                                <h6 class="font-semibold font-semibold lg:text-base text-xl">Adaptée</h6>
                                <p class="mt-5 mb-4 lg:text-base text-lg text-blueGray-500">
                                    Notre plateforme est adaptée à vos besoins.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="w-full text-center lg:px-8 lg:w-1/4 md:w-1/2 md:px-3">
                        <div
                            class="relative flex flex-col min-w-0 break-words bg-white w-full mb-8 shadow-lg rounded-xl h-80">
                            <div class="px-4 py-5 flex-auto">
                                <div
                                    class="text-center inline-flex items-center justify-center mb-5 rounded-full bg-pilates p-3 p-3 h-32 w-32">

                                </div>
                                <h6 class="font-semibold font-semibold lg:text-base text-xl">Actualisée</h6>
                                <p class="mt-5 mb-4 lg:text-base text-lg text-blueGray-500">
                                    Nos équipes sont présentes pour actualiserb la plateforme régulièrement
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="w-full text-center lg:px-8 lg:w-1/4 md:w-1/2 md:px-3">
                        <div
                            class="relative flex flex-col min-w-0 break-words bg-white w-full mb-8 shadow-lg rounded-xl h-80">
                            <div class="px-4 py-5 flex-auto">
                                <div
                                    class="text-center inline-flex items-center justify-center mb-5 rounded-full bg-yellow-300 p-3 p-3 h-32 w-32">

                                </div>
                                <h6 class="font-semibold font-semibold lg:text-base text-xl">Simple</h6>
                                <p class="mt-5 mb-4 lg:text-base text-lg text-blueGray-500">
                                    La simplicité est notre mot d’ordre pour faciliter votre expérience
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Testimony -->
        <section class="py-20">
            <div class="container mx-auto px-20">
                <div class="flex justify-center items-center">
                    <div class="grid lg:grid-cols-3 md:grid-cols-3 grid-cols-1 gap-2 lg:gap-32">
                        <div
                            class="flex justify-center flex-col items-center w-36 h-36 md:w-44 md:h-48 lg:w-56 lg:h-56">
                            <h2
                                class="lg:text-8xl md:text-4xl text-3xl font-extrabold leading-10 text-center text-[#A27DE7]">
                                67+</h2>
                            <p
                                class="mt-4 text-base md:text-lg lg:text-xl leading-none text-center text-gray-500 font-semibold">
                                Cours en ligne</p>
                        </div>
                        <div
                            class="flex justify-center flex-col items-center w-36 h-36 md:w-44 md:h-48 lg:w-56 lg:h-56">
                            <h2
                                class="lg:text-8xl md:text-4xl text-3xl font-extrabold leading-10 text-center text-[#A27DE7]">
                                50k+</h2>
                            <p
                                class="mt-4 text-base md:text-lg lg:text-xl leading-none text-center text-gray-500 font-semibold">
                                Élèves</p>
                        </div>
                        <div
                            class="flex justify-center flex-col items-center w-36 h-36 md:w-44 md:h-48 lg:w-56 lg:h-56">
                            <h2
                                class="lg:text-8xl md:text-4xl text-3xl font-extrabold leading-10 text-center text-[#A27DE7]">
                                12</h2>
                            <p
                                class="mt-4 text-base md:text-lg lg:text-xl leading-none text-center text-gray-500 font-semibold">
                                Professeurs passionnés</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- icons-1 -->
        <section class="bg-fuchsia-100 py-20">
            <div class="mx-auto container lg:px-20">
                <div class="flex flex-wrap items-start ">
                    <div class="lg:w-1/2 py-6 lg:px-2 w-full flex lg:justify-start justify-center items-center lg:items-start flex-col">
                        <div class="mb-6">
                            <img src="https://tuk-cdn.s3.amazonaws.com/can-uploader/feature_7-svg1.svg" alt="arrow-1">
                        </div>
                        <div class="text-gray-800 dark:text-white text-center lg:text-start text-4xl font-semibold">
                            <h2>Notre vision</h2>
                        </div>
                        <div class="text-gray-600 mt-4 text-xl text-center lg:text-start">
                            <p>Votre bien être est notre priorité, c’est pourquoi nous sommes persuadés de l’intérêt de
                                la pratique du Pilate au quotidien et en conscience.</p>
                        </div>
                    </div>
                    <div class="lg:w-1/2 py-6 lg:px-2 w-full flex lg:justify-start justify-center items-center lg:items-start flex-col">
                        <div class="mb-6">
                            <img src="https://tuk-cdn.s3.amazonaws.com/can-uploader/feature_7-svg1.svg" alt="arrow-1">
                        </div>
                        <div class="text-gray-800 dark:text-white text-center lg:text-start text-4xl font-semibold">
                            <h2>Notre mission</h2>
                        </div>
                        <div class="text-gray-600 mt-4 text-xl text-center lg:text-start">
                            <p>Nous souhaitons démocratiser la pratique du Pilate et la rendre accessible pour le plus
                                grand nombre d’entre vous.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- icons-2 -->
        <section class="py-20">
            <div class="mx-auto container lg:px-20">
                <div class="flex flex-wrap justify-around items-center ">
                    <div class="w-full lg:w-1/2 py-6 px-4 lg:px-24 rounded flex justify-center items-center flex-col text-center">
                        <div class="mb-6">
                            <svg id="Group_57" data-name="Group 57" xmlns="http://www.w3.org/2000/svg" width="102.681"
                                height="108.38" viewBox="0 0 102.681 108.38">
                                <rect id="Rectangle_89" data-name="Rectangle 89" width="102.681" height="108.38" rx="10"
                                    fill="#f8f5ff" />
                                <g id="Clock" transform="translate(20 20)">
                                    <path id="Path_73" data-name="Path 73"
                                        d="M233.76,165.1l-7.822-6.532V140.319a2.419,2.419,0,0,0-4.838,0v19.622c0,.054,0,.081.027.107a.162.162,0,0,0,.027.107c0,.054.027.081.027.134,0,.027.027.054.027.107s.027.081.054.134c0,.027.027.054.027.108.027.027.027.081.054.108s.027.081.054.107.027.054.054.108a.2.2,0,0,1,.054.107c.027.027.054.054.054.081.027.027.054.081.081.107l.081.081.081.081a.585.585,0,0,0,.135.107l.054.054h0l8.655,7.231a2.423,2.423,0,0,0,3.118-3.709Z"
                                        transform="translate(-192.125 -122.633)" fill="#3d7b74" stroke="#3d7b74"
                                        stroke-width="1" />
                                    <path id="Path_74" data-name="Path 74"
                                        d="M149.64,87.2a2.61,2.61,0,0,0,.027-.457V85.562a4.462,4.462,0,1,0-8.924,0v1.183a1.1,1.1,0,0,0,.027.3,31.34,31.34,0,1,0,8.87.161Zm-5,59.053a28.115,28.115,0,1,1,28.115-28.115A28.139,28.139,0,0,1,144.64,146.255Z"
                                        transform="translate(-113.3 -81.1)" fill="#3d7b74" stroke="#3d7b74"
                                        stroke-width="1" />
                                </g>
                            </svg>
                        </div>
                        <div class="text-gray-800 dark:text-white text-3xl font-semibold">
                            <h2>Des cours en ligne</h2>
                        </div>
                        <div class="text-gray-600 mt-4 text-xl">
                            <p>Nos cours sont adaptés à tous et facilement accessibles où que vous soyez.</p>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 py-6 px-4 lg:px-24 rounded flex justify-center items-center flex-col text-center">
                        <div class="mb-6">
                            <svg id="Group_60" data-name="Group 60" xmlns="http://www.w3.org/2000/svg" width="99.656"
                                height="108.38" viewBox="0 0 99.656 108.38">
                                <rect id="Rectangle_86" data-name="Rectangle 86" width="99.656" height="108.38" rx="10"
                                    fill="#f8f5ff" />
                                <g id="FEMALE" transform="translate(20 20)">
                                    <path id="Path_91" data-name="Path 91"
                                        d="M29.285,58.406A100.049,100.049,0,0,1,17.67,61.847q-.286.063-.562.153a5.884,5.884,0,0,0-3.12,2.395h0l0,.007-.01.019a5.942,5.942,0,0,0-.98,3.281v5.181a1.024,1.024,0,0,0,1.023,1.023H71.625a1.024,1.024,0,0,0,1.023-1.023V67.7a6.018,6.018,0,0,0-4.678-5.859A100.06,100.06,0,0,1,56.355,58.4a22.3,22.3,0,0,1-3.443-1.475h0c5.1-.321,10.255-.874,15.356-1.674A1.023,1.023,0,0,0,69,53.734c-2.7-4.672-4.093-11.372-4.8-16.291a5.906,5.906,0,0,0-.682-6.32c-.046-.651-.065-1.072-.072-1.208V22.244c0-.008,0-.015,0-.023C63.421,10.752,52.74,5.527,42.819,5.527S22.2,10.76,22.2,22.247v7.615c0,.008-.019.468-.074,1.268a5.9,5.9,0,0,0-.675,6.3c-.7,4.912-2.1,11.618-4.8,16.3a1.023,1.023,0,0,0,.728,1.52c5.13.8,10.284,1.354,15.358,1.669l-.008.009a22.369,22.369,0,0,1-3.441,1.475ZM26.774,38.713a3.894,3.894,0,0,1,0-7.789h1.006v7.789Zm31.084-7.789h1.006a3.894,3.894,0,0,1,0,7.789H57.858Zm3.535-7.944v5.9H24.244v-5.9a58.177,58.177,0,0,1,37.149,0ZM29.826,38.848V30.925H55.812v7.923a12.993,12.993,0,1,1-25.986,0Zm23.361,20.5.039.017c.149.065.307.133.471.2l.168.069c.117.048.234.1.359.146l.209.082.145.058a10.611,10.611,0,0,1-3.2,3.462,14.881,14.881,0,0,1-8.555,2.471A14.877,14.877,0,0,1,34.282,63.4a10.759,10.759,0,0,1-3.219-3.473l.123-.049.22-.087.322-.13.139-.058.058-.025q.2-.083.385-.164l.108-.047c.134-.058.26-.117.381-.171l.134-.064.039-.018c1.785,2.924,5.445,4.7,9.849,4.7s8.064-1.779,9.849-4.7h0c.043.02.084.04.128.058C52.922,59.232,53.052,59.29,53.187,59.351Zm-19.644,6A17.063,17.063,0,0,0,42.819,67.9a17.051,17.051,0,0,0,9.3-2.566,15.927,15.927,0,0,1,8.821,6.525H24.763a15.863,15.863,0,0,1,8.779-6.513Zm9.276-11.463a14.948,14.948,0,0,0,6.005-1.255A9.466,9.466,0,0,0,50.1,56.555a11.85,11.85,0,0,0,.932,1.321c-1.364,2.418-4.444,3.894-8.212,3.894s-6.847-1.477-8.212-3.893a12.061,12.061,0,0,0,.932-1.329,9.459,9.459,0,0,0,1.274-3.918A14.956,14.956,0,0,0,42.819,53.887Zm-13.7,6.75A12.463,12.463,0,0,0,31.6,63.854a17.752,17.752,0,0,0-8.568,6.9,18.965,18.965,0,0,0-6.592-6.081,3.823,3.823,0,0,1,.341-.256c.037-.025.076-.047.117-.071.084-.052.17-.1.257-.147.045-.024.091-.046.137-.068.089-.042.18-.08.272-.117.043-.017.086-.035.13-.05a3.838,3.838,0,0,1,.418-.117,102.245,102.245,0,0,0,11.006-3.211ZM15.038,67.706a3.928,3.928,0,0,1,.243-1.339,17.006,17.006,0,0,1,6.029,5.5H15.038ZM70.6,71.863H64.4A16.873,16.873,0,0,1,70.368,66.4a3.937,3.937,0,0,1,.234,1.306Zm-2.648-7.894c.041.015.081.031.122.047q.147.056.287.122l.133.066c.091.048.179.1.265.156.038.024.077.046.113.071a3.8,3.8,0,0,1,.338.258l.011.01a18.836,18.836,0,0,0-6.549,6.057,17.748,17.748,0,0,0-8.618-6.922,12.5,12.5,0,0,0,2.462-3.2,102.273,102.273,0,0,0,11.011,3.208,4.028,4.028,0,0,1,.426.122Zm-16.389-9A8.762,8.762,0,0,1,50.78,51.6,15.059,15.059,0,0,0,57.73,40.76h1.134a5.9,5.9,0,0,0,3.578-1.209,51.478,51.478,0,0,0,4.076,13.9C61.54,54.188,56.521,54.692,51.563,54.965ZM42.819,7.574c8.51,0,17.632,4.16,18.5,13.245a60.076,60.076,0,0,0-37,0C25.183,11.734,34.3,7.574,42.819,7.574ZM23.191,39.547a5.9,5.9,0,0,0,3.583,1.213h1.131A15.059,15.059,0,0,0,34.858,51.6a8.743,8.743,0,0,1-.784,3.36c-4.93-.268-9.949-.771-14.954-1.509A51.178,51.178,0,0,0,23.191,39.547Z"
                                        transform="translate(-12.993 -5.527)" fill="#3d7b74" stroke="#3d7b74"
                                        stroke-width="0.5" />
                                    <path id="Path_92" data-name="Path 92"
                                        d="M56.193,68.793a7.281,7.281,0,0,0,4.359,1.579,7.485,7.485,0,0,0,4.4-1.57,1.023,1.023,0,1,0-1.2-1.659,4.824,4.824,0,0,1-6.34.008,1.023,1.023,0,1,0-1.219,1.643Z"
                                        transform="translate(-30.752 -31.026)" fill="#3d7b74" stroke="#3d7b74"
                                        stroke-width="0.5" />
                                    <path id="Path_93" data-name="Path 93"
                                        d="M53.818,56.879a1.023,1.023,0,0,0,1.023-1.023V53.889a1.023,1.023,0,1,0-2.047,0v1.967A1.023,1.023,0,0,0,53.818,56.879Z"
                                        transform="translate(-29.521 -25.184)" fill="#3d7b74" stroke="#3d7b74"
                                        stroke-width="0.5" />
                                    <path id="Path_94" data-name="Path 94"
                                        d="M72.727,56.879a1.023,1.023,0,0,0,1.023-1.023V53.889a1.023,1.023,0,1,0-2.047,0v1.967A1.023,1.023,0,0,0,72.727,56.879Z"
                                        transform="translate(-37.373 -25.184)" fill="#3d7b74" stroke="#3d7b74"
                                        stroke-width="0.5" />
                                </g>
                            </svg>
                        </div>
                        <div class="text-gray-800 dark:text-white text-3xl font-semibold">
                            <h2>Instructeurs professionnels</h2>
                        </div>
                        <div class="text-gray-600 mt-4 text-xl">
                            <p>Nous mettons à votre disposition notre expérience pour que vous puissiez développer votre
                                pratique en toute sérénité</p>
                        </div>
                    </div>
                </div>
                <div
                    class="w-fit mx-auto py-6 px-4 rounded xl:w-96 w-60 flex justify-center items-center flex-col text-center">
                    <div class="mb-6">
                        <svg id="Group_59" data-name="Group 59" xmlns="http://www.w3.org/2000/svg" width="104.514"
                            height="101.219" viewBox="0 0 104.514 101.219">
                            <rect id="Rectangle_87" data-name="Rectangle 87" width="104.514" height="101.218" rx="10"
                                fill="#f8f5ff" />
                            <g id="muscle" transform="translate(20 20)">
                                <path id="Path_72" data-name="Path 72"
                                    d="M66.32,33.578a17.835,17.835,0,0,0-4.136-8.945L47.606,7.3A12.521,12.521,0,0,0,29.654,6.043l-7.763,7.006a7.1,7.1,0,0,0,0,10.486,11.894,11.894,0,0,0,1.571,1.238,15.147,15.147,0,0,0,5.129,2.335,8.622,8.622,0,0,0,7.67-2.125l1.409-1.261h0a14.077,14.077,0,0,1,3.535,7.52,13.762,13.762,0,0,1,0,4.017l-.647-.234A17.529,17.529,0,0,0,27.39,36.661a14.269,14.269,0,0,0-1.224-1.144A14.336,14.336,0,0,0,15.376,32.13a14.559,14.559,0,0,0-10,5.488A15.531,15.531,0,0,0,7.429,58.965a14.44,14.44,0,0,0,9.241,3.457h1.456a15.523,15.523,0,0,0,3.627-.864,40.309,40.309,0,0,0,11.552,2.5h2.31a43.931,43.931,0,0,0,25.275-8.595,2.465,2.465,0,0,0,.624-.677A31.9,31.9,0,0,0,66.32,33.578Zm-8.5,18.334a38.749,38.749,0,0,1-24.305,7.357,34.13,34.13,0,0,1-6.654-1.1,17.565,17.565,0,0,0,1.248-1.378,2.353,2.353,0,0,0-.4-3.225,2.293,2.293,0,0,0-3.2.306,10.02,10.02,0,0,1-6.931,3.783,9.841,9.841,0,0,1-7.37-2.335,10.778,10.778,0,0,1-1.34-14.877,9.886,9.886,0,0,1,14.232-1.471,10.481,10.481,0,0,1,2.865,3.947A2.3,2.3,0,0,0,29,44.146a2.348,2.348,0,0,0,1.213-3.071l-.3-.607a12.608,12.608,0,0,1,9.242-1.051,12.336,12.336,0,0,1,5.2,3.153,2.293,2.293,0,0,0,3.258,0,2.354,2.354,0,0,0,0-3.293,19.286,19.286,0,0,0-2.31-1.892,18.711,18.711,0,0,0-4.944-17.633,1.421,1.421,0,0,0,.162-.187l1.224-3.059A2.357,2.357,0,0,0,41.5,14.1a2.3,2.3,0,0,0-4.041.654l-1.225,3.059a6.4,6.4,0,0,1-1.71,2.335L33.12,21.41a4.083,4.083,0,0,1-3.581,1.051A10.57,10.57,0,0,1,25.981,20.9a10.46,10.46,0,0,1-1.086-.864,2.4,2.4,0,0,1-.023-3.527L32.635,9.5a7.913,7.913,0,0,1,11.552.817L58.765,27.552a13.446,13.446,0,0,1,3.1,6.656,27.067,27.067,0,0,1-4.043,17.61Z"
                                    transform="translate(-2.054 -2.838)" fill="#3d7b74" />
                            </g>
                        </svg>
                    </div>
                    <div class="text-gray-800 dark:text-white text-3xl font-semibold">
                        <h2>Pour tous niveaux</h2>
                    </div>
                    <div class="text-gray-600 mt-4 text-xl">
                        <p>Nos cours en ligne s’adaptent aux niveaux de chacun (du débutant au confirmé)</p>
                    </div>
                </div>
            </div>
        </section>

        @livewire('public.index.testimonies')
    </div>
    @push('modals')
    <script src="https://vjs.zencdn.net/7.19.2/video.min.js"></script>
    @endpush
</x-guest-layout>
