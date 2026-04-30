<x-guest-layout>
    <!-- Hero -->
    <section class="relative pt-16 pb-32 flex content-center items-center justify-center min-height-300">
        <div class="absolute top-0 w-full h-full bg-center bg-cover blur-sm" style="background-image: url('{{asset('guest/img/background-1.jpg')}}');">
        </div>
        <div class="container relative mx-auto mt-28">
            <div class="items-center flex flex-wrap ">
                <div class="w-full lg:w-8/12 px-4 mx-auto text-center">
                    <div class="">
                        <h1 class="font-semibold text-6xl leading-snug text-black">
                            FAQ
                        </h1>
                        <p class="mt-14 mb-36 text-lg text-white">
                            Pratiquez le Pilates avec les meilleurs professeurs
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="bg-principal">
        <section class="container mx-auto p-20">
            <div class="flex">
                <div class="w-full lg:w-1/2 pr-10">
                    <div class="space-y-4">
                        <div class="border-b">
                            <button type="button" aria-label="Open item" title="Open item" class="flex items-center justify-between w-full p-4 focus:outline-none">
                                <p class="text-lg font-medium">The quick, brown fox jumps over a lazy dog?</p>
                                <!-- Add "transform rotate-180" classes on svg, if is open" -->
                                <svg class="text-purple-600 w-7 text-gray-600 transition-transform duration-200" viewBox="0 0 30 30">
                                    <polyline fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round" stroke-miterlimit="10" points="2,7 12,17 22,7" stroke-linejoin="round"></polyline>
                                </svg>
                            </button>
                            <!-- Show content if open -->
                            <div class="p-4 pt-0"><p class="text-gray-700">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque rem aperiam, eaque ipsa quae.</p></div>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 pl-10">
                    <p class="uppercase text-primary font-medium">ASK A QUESTION</p>
                    <h1 class="text-4xl font-bold xl:block hidden leading-tight text-gray-800 dark:text-white ">Frequently Asked Questions</h1>
                    <div class="pt-20">
                        <img src="{{asset('guest/img/video-cover.jpg')}}" alt="team" class="rounded-xl object-cover" width="auto" height="400">
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container mx-auto p-20">
                <div class="bg-primary bg-opacity-10 rounded-xl px-20 py-10 text-center">
                    <h2 class="text-primary font-semibold text-2xl lg:text-5xl mb-12">Vous hésitez ?</h2>
                    <p class="text-[#707070] font-semibold text-lg mb-9">Contactez-nous dès maintenant pour plus de renseignements</p>
                    <div class="flex gap-8 justify-center items-center">
                        <a class="flex items-center p-6 rounded-[30px] text-white font-semibold bg-primary" href="">
                            <svg class="h-4 mr-2" xmlns="http://www.w3.org/2000/svg" width="26" height="25.237" viewBox="0 0 26 25.237">
                                <g id="phone" transform="translate(0.001 0.007)">
                                    <path id="Path_657" data-name="Path 657" d="M95.974,83.3a.785.785,0,0,1,.5-.233.831.831,0,0,1,.906.731l.873,7.855a.939.939,0,0,1,0,.184.834.834,0,0,1-.906.731L89.493,91.7A.837.837,0,0,1,89,90.279l2.308-2.311-2.5-2.5a.834.834,0,0,1,0-1.175l1.178-1.184a.834.834,0,0,1,1.178,0h0l2.5,2.517Z" transform="translate(-86.892 -81.344)" fill="#fff" opacity="0.3"/>
                                    <path id="Path_658" data-name="Path 658" d="M95.8,94.408l3.674-3.677a3.342,3.342,0,0,0,.625-3.852l-.208-.417a3.323,3.323,0,0,1,.625-3.843l4.55-4.562a.834.834,0,0,1,1.178,0,.907.907,0,0,1,.157.215l1.84,3.686a7.32,7.32,0,0,1-1.363,8.447l-10,9.994a9.037,9.037,0,0,1-9.26,2.184l-4.03-1.332a.843.843,0,0,1-.526-1.06.819.819,0,0,1,.2-.323l4.42-4.42a3.323,3.323,0,0,1,3.849-.625l.417.208A3.323,3.323,0,0,0,95.8,94.408Z" transform="translate(-83.02 -77.82)" fill="#fff" fill-rule="evenodd"/>
                                </g>
                            </svg>
                            Appelez-nous maintenant
                        </a>
                        <a class="flex items-center p-6 rounded-[30px] text-white font-semibold bg-primary" href="">
                            <svg class="h-4 mr-2" xmlns="http://www.w3.org/2000/svg" width="34.987" height="25.269" viewBox="0 0 34.987 25.269">
                                <path id="Path_560" data-name="Path 560" d="M82.874,65a1.944,1.944,0,0,0-1.944,1.944v21.38a1.944,1.944,0,0,0,1.944,1.944h31.1a1.944,1.944,0,0,0,1.944-1.944V66.941A1.944,1.944,0,0,0,113.972,65Zm29.466,4.167a1.458,1.458,0,0,0-1.974-.592h0L98.425,75,86.48,68.572A1.458,1.458,0,1,0,85.026,71.1l.072.041,12.634,6.783a1.451,1.451,0,0,0,1.383,0l12.634-6.783a1.458,1.458,0,0,0,.592-1.974Z" transform="translate(-80.93 -65)" fill="#fff" fill-rule="evenodd"/>
                            </svg>
                            Envoyez-nous un mail
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-guest-layout>

