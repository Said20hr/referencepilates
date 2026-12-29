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
                                <x-validation-errors class="mb-4" />
                                <form method="POST" action="{{ route('password.update') }}" data-rp-form>
                                    @csrf

                                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                                    <div class="block">
                                        <x-label for="email" value="{{ __('Email') }}" />
                                        <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus />
                                    </div>

                                    <div class="mt-4">
                                        <x-label for="password" value="{{ __('Password') }}" />
                                        <x-input id="password" class="block mt-1 w-full" type="password" name="password" minlength="8" required autocomplete="new-password" />
                                    </div>

                                    <div class="mt-4">
                                        <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                                        <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" data-same="password" required autocomplete="new-password" />
                                    </div>

                                    <div class="flex items-center justify-center mt-4">
                                        <x-button>
                                            {{ __('Réinitialisation du mot de passe') }}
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
