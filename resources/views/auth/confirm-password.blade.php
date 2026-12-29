<x-guest-layout>
    <section class="relative w-full h-full bg-cover bg-right xl:py-40 lg:py-40 py-28 min-h-screen"
             style="background-image: url({{asset('guest/img/back.svg')}});">
        <div class="absolute top-0 w-full h-full bg-gray-900 bg-opacity-40 bg-left bg-no-repeat  backdrop-blur-sm"></div>
        <div class="absolute top-0 w-full h-full bg-full bg-no-repeat "></div>
        <div class="container mx-auto h-full px-4 sm:px-20">
            <div class="flex content-center items-start justify-center h-full">
                <div class="w-full xl:w-1/3">
                    <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded-2xl bg-white rounded-xl">
                        <div class="px-8 py-6">
                            <div class="flex justify-center items-center gap-4 my-6">
                                <button class="font-medium text-blueGray-800 uppercase font-semibold text-2xl">
                                    {{__('Réinitialisation du mot de passe')}}
                                </button>
                            </div>
                            <div class="flex-auto mt-6">
                                <div class="mb-4 text-sm text-gray-600">
                                    {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
                                </div>
                                <x-validation-errors class="mb-4" />
                                <form method="POST" action="{{ route('password.confirm') }}" data-rp-form>
            @csrf

            <div>
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" autofocus />
            </div>

            <div class="flex justify-end mt-4">
                <x-button class="ml-4">
                    {{ __('Confirm') }}
                </x-button>
            </div>
        </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>



