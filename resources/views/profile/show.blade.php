<x-layouts.client>
    <div class="container-fluid px-16 pt-32 pb-40 bg-gradient-to-b from-violet-50 md:from-violet-50">
        <div x-data="{ item: window.location.hash ? window.location.hash.substring(1) : 'general' }">
            <div class="py-4">
                <h2 class="text-4xl mb-3 font-bold text-purple-900"> {{__('Paramètres de profil')}} </h2>
            </div>
            <div class="py-2">
                <nav class="cd-secondary-nav flex-wrap border-b md:m-0 nav-small">
                    <ul class="px-0">
                <li class="mr-6" :class="{ 'active': item === 'general' }">
                    <a href="#" class="pill"  @click.prevent="item = 'general'; window.location.hash = 'general'">{{__('informations générales')}}</a>
                </li>
                <li class="mr-6" :class="{ 'active': item === 'password' }">
                    <a href="#" class="pill" @click.prevent="item = 'password'; window.location.hash = 'password'">{{__('Mot de passe')}}</a>
                </li>
                <li class="mr-6" :class="{ 'active': item === '2fa' }">
                    <a href="#" class="pill" @click.prevent="item = '2fa'; window.location.hash = '2fa'">{{__('Authentification deux facteurs')}}</a>
                </li>
                <li class="mr-6" :class="{ 'active': item === 'sessions' }">
                    <a href="#" class="pill" @click.prevent="item = 'sessions'; window.location.hash = 'sessions'">Sessions</a>
                </li>
                <li class="mr-6" :class="{ 'active': item === 'account' }">
                    <a href="#" class="pill" @click.prevent="item = 'account'; window.location.hash = 'account'">Préférences compte</a>
                </li>
            </ul>
                </nav>
            </div>
            <div class="max-w-7xl mx-auto py-6">
                <div class="mt-3" x-show.duration.200s="item === 'general'"
                 transition:enter="transition ease-in-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-x-0 -translate-x-1/2"
                 x-transition:enter-end="opacity-100 transform scale-x-100 translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300"
                 x-transition:leave-start="opacity-100 transform scale-x-100 translate-x-0"
                 x-transition:leave-end="opacity-0 transform scale-x-0 -translate-x-1/2"
                 style="display: none">
                @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                    @livewire('profile.update-profile-information-form')
                @endif
            </div>
            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                <div class="mt-3" x-show.duration.200s="item === 'password'"
                     transition:enter="transition ease-in-out duration-300"
                     x-transition:enter-start="opacity-0 transform scale-x-0 -translate-x-1/2"
                     x-transition:enter-end="opacity-100 transform scale-x-100 translate-x-0"
                     x-transition:leave="transition ease-in-out duration-300"
                     x-transition:leave-start="opacity-100 transform scale-x-100 translate-x-0"
                     x-transition:leave-end="opacity-0 transform scale-x-0 -translate-x-1/2"
                     style="display: none">
                    @livewire('profile.update-password-form')
                </div>
            @endif
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <div class="mt-3" x-show.duration.200s="item === '2fa'"
                     transition:enter="transition ease-in-out duration-300"
                     x-transition:enter-start="opacity-0 transform scale-x-0 -translate-x-1/2"
                     x-transition:enter-end="opacity-100 transform scale-x-100 translate-x-0"
                     x-transition:leave="transition ease-in-out duration-300"
                     x-transition:leave-start="opacity-100 transform scale-x-100 translate-x-0"
                     x-transition:leave-end="opacity-0 transform scale-x-0 -translate-x-1/2"
                     style="display: none">
                    @livewire('profile.two-factor-authentication-form')
                </div>
            @endif
            <div class="mt-3" x-show.duration.200s="item === 'sessions'"
                 transition:enter="transition ease-in-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-x-0 -translate-x-1/2"
                 x-transition:enter-end="opacity-100 transform scale-x-100 translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300"
                 x-transition:leave-start="opacity-100 transform scale-x-100 translate-x-0"
                 x-transition:leave-end="opacity-0 transform scale-x-0 -translate-x-1/2"
                 style="display: none">
                @livewire('profile.logout-other-browser-sessions-form')
            </div>
            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                <div class="mt-3" x-show.duration.200s="item === 'account'"
                     transition:enter="transition ease-in-out duration-300"
                     x-transition:enter-start="opacity-0 transform scale-x-0 -translate-x-1/2"
                     x-transition:enter-end="opacity-100 transform scale-x-100 translate-x-0"
                     x-transition:leave="transition ease-in-out duration-300"
                     x-transition:leave-start="opacity-100 transform scale-x-100 translate-x-0"
                     x-transition:leave-end="opacity-0 transform scale-x-0 -translate-x-1/2"
                     style="display: none">
                    @livewire('profile.delete-user-form')
                </div>
            @endif
        </div>
    </div>
    </div>
</x-layouts.client>
