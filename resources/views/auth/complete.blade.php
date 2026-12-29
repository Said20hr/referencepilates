<x-guest-layout>
  <section class="relative w-full h-full bg-cover bg-right xl:py-40 lg:py-40 py-28 min-h-screen"
    style="background-image: url({{asset('guest/img/back.svg')}});">
    <div class="absolute top-0 w-full h-full bg-gray-900 bg-opacity-40 bg-left bg-no-repeat backdrop-blur-sm">
    </div>
    <div class="xl:absolute top-0 w-full h-full bg-full bg-no-repeat "></div>
    <div class="container mx-auto h-full px-4 sm:px-20 flex justify-center">
      <div class="w-full xl:w-1/3">
        <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded-2xl bg-white rounded-xl">
          <div class="px-10 py-6">
            <div class="flex justify-center items-center gap-4 my-6">
              <button class="font-medium text-blueGray-800 uppercase font-semibold text-xl ">Compléter votre
                profil</button>
            </div>
            <div class="flex-auto mt-6">
              <x-validation-errors class="mb-4" />
              <form method="POST" action="{{ route('complete.update',auth()->user()->id) }}" data-rp-form>
                @csrf

                @method('PUT')

                <div class="mt-4">
                  <x-label for="password" value="{{ __('Mot de passe') }}" />
                  <x-input id="password" class="block mt-1 w-full" type="password" name="password" required
                    autocomplete="new-password" />
                </div>

                <div class="mt-4">
                  <x-label for="password_confirmation" value="{{ __('Confirmer mot de passe') }}" />
                  <x-input id="password_confirmation" class="block mt-1 w-full" type="password"
                    name="password_confirmation" required autocomplete="new-password" />
                </div>
                <div class="mt-4">
                  <x-label for="health">
                    <div class="flex items-start">
                      <x-checkbox name="health" id="health" required="" />
                      <div class="ml-2">
                        {!! __("Je déclare être apte à la pratique du Pilates et n'avoir aucune contre-indication
                        médicale.") !!}
                      </div>
                    </div>
                  </x-label>
                </div>
                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                  <x-label for="terms">
                    <div class="flex items-start">
                      <x-checkbox name="terms" id="terms" required />
                      <div class="ml-2">
                        {!! __('I agree to the :terms_of_service and :privacy_policy', [
                        'terms_of_service' => '<a target="_blank" href="'.route('terms').'"
                          class="underline text-sm text-gray-600 hover:text-gray-900">'.__('Terms of Service').'</a>',
                        ]) !!}
                      </div>
                    </div>
                  </x-label>
                </div>
                @endif
                <div class="mt-5">
                  <x-button
                    class="text-white active:bg-blueGray-600 font-bold uppercase px-6 py-6 h-12 rounded shadow hover:shadow-lg outline-none focus:outline-none mr-1 mb-1 w-full ease-linear transition-all duration-150">
                    {{ __('Créer nouveau compte') }}
                  </x-button>
                </div>
              </form>
              <div class="flex flex-wrap justify-center items-center my-2">
                <div>
                    <form action="{{route('complete.destroy',auth()->user()->id)}}" method="post">
                        @method('delete')
                        @csrf
                        <button type="submit"
                                class="text-blueGray-800 text-lg hover:text-red-500"><small>{{__('Voulez vous supprimer ce
                      compte?')}}</small>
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
