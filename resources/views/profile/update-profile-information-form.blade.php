<x-form-section submit="updateProfileInformation">
    <x-slot name="title">
        {{ __('Information Profil ') }}
    </x-slot>
    <x-slot name="description">
        {{ __('Mettre à jour le compte : information & adresse mail.') }}
    </x-slot>

    <x-slot name="form">
        <div class="flex w-full items-center justify-between py-4">
            <div class="w-1/3">
                <span class="text-gray-800 font-semibold text-sm">Nom</span>
            </div>
            <div class="w-2/3 flex flex-wrap">
                <!-- FirstName -->
                <div class="lg:w-1/2 w-full px-2 flex flex-wrap">
                    <x-input id="firstName" type="text" class="mt-1 block w-full" placeholder="Nom"
                        wire:model.live="state.firstName" autocomplete="firstName" />
                    <x-input-error for="firstName" class="mt-2" />
                </div>
                <!-- LastName -->
                <div class="lg:w-1/2 w-full px-2 flex flex-wrap">
                    <x-input id="lastName" type="text" class="mt-1 block w-full" placeholder="Prénom"
                        wire:model.live="state.lastName" />
                    <x-input-error for="lastName" class="mt-2" />
                </div>
            </div>
        </div>
        <div class="divide"></div>
        <!-- Contact information -->
        <div class="flex w-full items-center justify-between py-4">
            <div class="w-1/3">
                <span class="text-gray-800 font-semibold text-sm">Information contact</span>
            </div>
            <div class="w-2/3 flex flex-wrap">
                <!-- Email -->
                <div class="lg:w-1/2 w-full px-2 flex flex-wrap">
                    <x-input id="email" type="email" class="mt-1 block w-full" placeholder="Email"
                        wire:model.live="state.email" readonly autocomplete="email" />
                    <x-input-error for="email" class="mt-2" />
                </div>
                <!-- Phone -->
                <div class="lg:w-1/2 w-full px-2 flex flex-wrap">
                    <x-input id="phone" type="text" class="mt-1 block w-full" placeholder="Téléphone"
                        wire:model.live="state.phone" autocomplete="phone" />
                    <x-input-error for="phone" class="mt-2" />
                </div>
            </div>
        </div>
        <!-- Contact information -->
        <div class="flex w-full items-center justify-between py-4 mb-2">
            <div class="w-1/3">

            </div>
            <div class="w-2/3 flex flex-wrap">
                <!-- Birth_date -->
                <div class="lg:w-1/2 w-full px-2 flex flex-wrap">
                    <x-input id="birth_date" type="date" class="mt-1 block w-full" placeholder="Date d'anniversaire"
                        wire:model.live="state.birth_date" autocomplete="email" />
                    <x-input-error for="birth_date" class="mt-2" />
                </div>

            </div>
        </div>
        <div class="divide"></div>
        <!-- Profile Photo -->
        {{-- <div class="flex w-full items-center justify-between pt-6 pb-3 border-t border-b border-slate-300">
            <div class="w-1/3">
                <div class="text-gray-800 font-semibold text-normal">Votre photo</div>
                <div class="text-gray-600 text-xs">Mettre à jour votre photo de profile</div>
            </div>
            <div class="w-2/3 flex flex-wrap">
                <!-- Profile Photo -->
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <div x-data="{photoName: null, photoPreview: null}"
                    class="flex justify-between items-center w-full px-4">
                    <div class="w-1/3">
                        <!-- Profile Photo File Input -->
                        <input type="file" class="hidden" wire:model.live="photo" x-ref="photo" x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            " />
                        <!-- Current Profile Photo -->
                        <div class="text-center" x-show="! photoPreview">
                            <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}"
                                class="border shadow border-gray-600 mx-auto rounded-full h-24 w-24 object-cover">
                        </div>
                        <!-- New Profile Photo Preview -->
                        <div class="text-center" x-show="photoPreview" style="display: none;">
                            <span class="block rounded-full h-24 w-24 bg-cover bg-no-repeat bg-center"
                                x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                            </span>
                        </div>
                    </div>
                    <div class="w-2/3 text-center ">
                        <x-secondary-button class="btn text-center w-2/3 my-2" type="button"
                            x-on:click.prevent="$refs.photo.click()">
                            {{ __('Sélectionner une nouvelle photo') }}
                        </x-secondary-button>
                        @if ($this->user->profile_photo_path)
                        <x-secondary-button type="button"
                            class="btn text-center w-2/3 my-2 gradient-btn-2 text-white"
                            wire:click="deleteProfilePhoto">
                            {{ __('Supprimer Photo') }}
                        </x-secondary-button>
                        @endif
                    </div>
                    <x-input-error for="photo" class="my-2" />
                </div>
                @endif
            </div>
        </div> --}}
        <div class="divide"></div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3" on="saved">
            {{ __('Enregistré.') }}
        </x-action-message>

        <x-button wire:loading.attr="disabled" wire:target="photo">
            {{ __('Enregistrer') }}
        </x-button>
    </x-slot>
</x-form-section>
