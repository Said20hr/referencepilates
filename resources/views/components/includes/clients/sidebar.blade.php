<div class="sidebar">
    <div class="sidebar_inner" data-simplebar>

        {{-- User card --}}
        <div class="px-4 py-5 mb-2">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-teal-50 border border-teal-100">
                <img src="{{ asset(auth()->user()->profile_photo_url) }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-10 h-10 rounded-full object-cover ring-2 ring-white shadow-sm shrink-0">
                <div class="min-w-0">
                    <p class="text-sm font-bold text-gray-800 truncate leading-tight">
                        {{ auth()->user()->firstName ?? auth()->user()->name }}
                    </p>
                    <p class="text-xs text-teal-600 font-semibold truncate leading-tight mt-0.5">
                        {{ auth()->user()->role_id == 1 ? 'Administrateur' : 'Membre actif' }}
                    </p>
                </div>
                <span class="ml-auto shrink-0 w-2 h-2 rounded-full bg-teal-500 ring-2 ring-teal-100"></span>
            </div>
        </div>

        {{-- Principal --}}
        <ul class="side_links" data-sub-title="Pratique">

            <li class="{{ request()->is('dashboard/courses*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.courses.index') }}">
                    <ion-icon name="play-circle" class="bg-teal-600 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Mes vidéos') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('dashboard/categories*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.categories') }}">
                    <ion-icon name="albums" class="bg-teal-500 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Catégories') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('dashboard/calendar') ? 'active' : '' }}">
                <a href="{{ route('dashboard.calendar') }}">
                    <ion-icon name="calendar-outline" class="bg-teal-400 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Mon planning') }}</span>
                </a>
            </li>

        </ul>

        {{-- Mon espace --}}
        <ul class="side_links" data-sub-title="Mon espace">

            <li class="{{ request()->is('dashboard/favorites*') ? 'active' : '' }}">
                <a href="#">
                    <ion-icon name="heart-outline" class="bg-rose-400 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Mes favoris') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('dashboard/progress*') ? 'active' : '' }}">
                <a href="#">
                    <ion-icon name="trending-up-outline" class="bg-indigo-400 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Ma progression') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('dashboard/billing*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.billing.index') }}">
                    <ion-icon name="card-outline" class="bg-teal-600 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Mon abonnement') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('dashboard/historique*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.historique.index') }}">
                    <ion-icon name="wallet-outline" class="bg-teal-500 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Mes factures') }}</span>
                </a>
            </li>

        </ul>

        {{-- Communication --}}
        <ul class="side_links" data-sub-title="Communication">

            <li class="{{ request()->is('dashboard/contacts*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.contacts.index') }}">
                    <ion-icon name="mail-outline" class="bg-teal-600 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Messages reçus') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('dashboard/notifications*') ? 'active' : '' }}">
                <a href="#">
                    <ion-icon name="notifications-outline" class="bg-teal-500 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Notifications') }}</span>
                    @if(auth()->user()->unreadNotifications && auth()->user()->unreadNotifications->count() > 0)
                        <span class="ml-auto text-xs font-bold bg-teal-500 text-white px-1.5 py-0.5 rounded-full leading-none">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </a>
            </li>

        </ul>

        {{-- Paramètres --}}
        <ul class="side_links" data-sub-title="Compte">

            <li class="{{ request()->is('user/profile') ? 'active' : '' }}">
                <a href="{{ route('profile.show') }}">
                    <ion-icon name="settings-outline" class="side-icon"></ion-icon>
                    {{ __('Paramètres du compte') }}
                </a>
            </li>

            <li class="{{ request()->is('dashboard/terms') ? 'active' : '' }}">
                <a href="{{ route('dashboard.terms') }}">
                    <ion-icon name="document-outline" class="side-icon"></ion-icon>
                    {{ __("Conditions d'utilisation") }}
                </a>
            </li>

            <li class="{{ request()->is('dashboard/privacy') ? 'active' : '' }}">
                <a href="{{ route('dashboard.privacy') }}">
                    <ion-icon name="document-text-outline" class="side-icon"></ion-icon>
                    {{ __('Confidentialité') }}
                </a>
            </li>

            <li>
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf
                    <a href="{{ route('logout') }}" @click.prevent="$root.submit()"
                       class="!text-red-500 hover:!bg-red-50">
                        <ion-icon name="log-out-outline" class="side-icon !text-red-400"></ion-icon>
                        {{ __('Se déconnecter') }}
                    </a>
                </form>
            </li>

        </ul>

        {{-- Footer links --}}
        <div class="side_foot_links">
            <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
            <a href="{{ route('contact') }}">{{ __('Nous contacter') }}</a>
            <a href="{{ route('who-we-are') }}">{{ __('Qui sommes-nous ?') }}</a>
        </div>

    </div>

    <div class="side_overly" uk-toggle="target: #wrapper ; cls: is-collapse is-active"></div>
</div>
