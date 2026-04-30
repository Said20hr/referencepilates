<x-guest-layout>
    <section class="relative w-full h-full bg-cover bg-right xl:py-40 lg:py-40 py-28 min-h-screen"
             style="background-image: url({{asset('guest/img/back.svg')}});">
        <div class="absolute top-0 w-full h-full bg-gray-900 bg-opacity-40 bg-left bg-no-repeat  backdrop-blur-sm"></div>
        <div class="absolute top-0 w-full h-full bg-full bg-no-repeat "></div>
        <div class="container mx-auto h-full px-20 mt-20">
            <div class="flex content-center items-start justify-center h-full">
                <div class="w-full xl:w-1/3">
                    <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded-2xl bg-white rounded-xl">
                        <div class="px-8 py-6">
        <div class="mb-4 text-sm text-gray-600">
            {{ __('Before continuing, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ __('A new verification link has been sent to the email address you provided in your profile settings.') }}
            </div>
        @endif
        <div class="mt-4 flex items-center justify-between">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <div>
                    <x-button type="submit">
                        {{ __('Renvoyé l\'email') }}
                    </x-button>
                </div>
            </form>

            <div class="ml-2">

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf

                    <button type="submit" class="btn btn-primary rounded-lg font-bold text-gray-600 hover:text-gray-900">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
