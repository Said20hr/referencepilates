@if(!request()->is('dashboard/calendar'))
    <div class="px-8 border-t py-5 bg-gray-900">
        <div class="flex flex-col items-center justify-between lg:flex-row max-w-6xl mx-auto lg:space-y-0 space-y-3">
            <p class="capitalize font-medium text-white"> © copyright 2022  Pilates</p>
            <div class="lg:flex space-x-4 text-white capitalize hidden">
                <div class="copyright text-center text-sm text-muted text-lg-start">
                    Made  <i class="fa fa-heart text-red-500"></i> by
                    <a href="https://darlowparis.com" class="font-weight-bold text-white hover:text-gray-100" target="_blank"> Darlow Company</a>
                </div>
            </div>
        </div>
        @else
            <div class="px-6 border-t py-4 bg-gray-900">
                <div class="flex items-center justify-between lg:flex-row  mx-auto">
                    <a class="capitalize font-medium text-white"> © copyright 2022  Pilates</a>
                    <div class="lg:flex text-white capitalize hidden">
                        <a href="#" class="text-gray-50 pl-4 text-sm"> A propos</a>
                        <a href="#" class="text-gray-50 pl-4 text-sm"> Faq</a>
                        <a href="#" class="text-gray-50 pl-4 text-sm"> Contactez-nous</a>
                        <a href="#" class="text-gray-50 pl-4 text-sm"> Qui sommes-nous?</a>
                    </div>
                </div>
            </div>
@endif
