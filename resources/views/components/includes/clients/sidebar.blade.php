<div class="sidebar bg-teal-100/40 border-r border-gray-200">
    <div class="sidebar_inner" data-simplebar>

        {{-- User card --}}


        {{-- Principal --}}
        <ul class="side_links" data-sub-title="Pratique">

            <li class="{{ request()->is('dashboard/courses*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.courses.index') }}">
                    <ion-icon name="play-circle" class="bg-teal-600 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Mes vidéos') }}</span>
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

    </div>

    <div class="side_overly" uk-toggle="target: #wrapper ; cls: is-collapse is-active"></div>
</div>
