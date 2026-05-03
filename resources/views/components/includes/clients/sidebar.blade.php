<div class="sidebar bg-teal-100/40 border-r border-gray-200">
    <div class="sidebar_inner" data-simplebar>

        @php
            $user        = auth()->user();
            $isAdmin     = $user->role_id === 1;
            $sidebarPlan = \App\Models\Plan::first();

            $hasVip = $user->vip > 0 &&
                      $user->vip > \Carbon\Carbon::parse($user->created_at)->diffInDays(now());
        @endphp

        {{-- ── Pratique ── --}}
        <ul class="side_links" data-sub-title="Pratique">

            @if($isAdmin || $hasVip || ($sidebarPlan && Blade::check('StripeSubscribe', $sidebarPlan)))

                <li class="{{ request()->is('mon-espace/courses*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.courses.index') }}">
                        <ion-icon name="play-circle" class="bg-teal-600 p-1 rounded-md side-icon text-white"></ion-icon>
                        <span>{{ __('Vidéos') }}</span>
                    </a>
                </li>

                <li class="{{ request()->is('mon-espace/calendar') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.calendar') }}">
                        <ion-icon name="calendar-outline" class="bg-teal-400 p-1 rounded-md side-icon text-white"></ion-icon>
                        <span>{{ __('Mon programme') }}</span>
                    </a>
                </li>

            @else

                <li class="opacity-40 pointer-events-none select-none">
                    <a href="#">
                        <ion-icon name="play-circle" class="bg-teal-600 p-1 rounded-md side-icon text-white"></ion-icon>
                        <span>{{ __('Vidéos') }}</span>
                        <ion-icon name="lock-closed-outline" class="ml-auto text-gray-400 text-xs"></ion-icon>
                    </a>
                </li>

                <li class="opacity-40 pointer-events-none select-none">
                    <a href="#">
                        <ion-icon name="calendar-outline" class="bg-teal-400 p-1 rounded-md side-icon text-white"></ion-icon>
                        <span>{{ __('Mon programme') }}</span>
                        <ion-icon name="lock-closed-outline" class="ml-auto text-gray-400 text-xs"></ion-icon>
                    </a>
                </li>

            @endif

        </ul>

        {{-- ── Mon espace ── --}}
        <ul class="side_links" data-sub-title="Mon espace">

            @if($isAdmin || $hasVip || ($sidebarPlan && Blade::check('StripeSubscribe', $sidebarPlan)))

                <li class="{{ request()->is('mon-espace/categories*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.categories') }}">
                        <ion-icon name="grid-outline" class="bg-rose-400 p-1 rounded-md side-icon text-white"></ion-icon>
                        <span>{{ __('Catégories') }}</span>
                    </a>
                </li>

                <li class="{{ request()->is('mon-espace/progress*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.progress')}}">
                        <ion-icon name="trending-up-outline" class="bg-indigo-400 p-1 rounded-md side-icon text-white"></ion-icon>
                        <span>{{ __('Ma progression') }}</span>
                    </a>
                </li>

                <li class="{{ request()->is('mon-espace/billing*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.billing.index') }}">
                        <ion-icon name="card-outline" class="bg-teal-600 p-1 rounded-md side-icon text-white"></ion-icon>
                        <span>{{ __('Mon abonnement') }}</span>
                    </a>
                </li>

                <li class="{{ request()->is('mon-espace/historique*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.historique.index') }}">
                        <ion-icon name="wallet-outline" class="bg-teal-500 p-1 rounded-md side-icon text-white"></ion-icon>
                        <span>{{ __('Historique de paiements') }}</span>
                    </a>
                </li>

            @else

                {{-- Only billing visible — user needs to subscribe --}}
                <li class="{{ request()->is('mon-espace/billing*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.billing.index') }}">
                        <ion-icon name="card-outline" class="bg-teal-600 p-1 rounded-md side-icon text-white"></ion-icon>
                        <span>{{ __('Mon abonnement') }}</span>
                        <span class="ml-auto text-xs font-bold bg-amber-400 text-white px-1.5 py-0.5 rounded-full leading-none">!</span>
                    </a>
                </li>

            @endif

        </ul>

        {{-- ── Assistance ── --}}
        <ul class="side_links" data-sub-title="Assistance">

            <li class="{{ request()->is('mon-espace/contacts*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.contacts.index') }}">
                    <ion-icon name="mail-outline" class="bg-teal-600 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Support & Contact') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('mon-espace/notifications*') ? 'active' : '' }}">
                <a href="#">
                    <ion-icon name="notifications-outline" class="bg-teal-500 p-1 rounded-md side-icon text-white"></ion-icon>
                    <span>{{ __('Notifications') }}</span>
                    @if($user->unreadNotifications && $user->unreadNotifications->count() > 0)
                        <span class="ml-auto text-xs font-bold bg-teal-500 text-white px-1.5 py-0.5 rounded-full leading-none">
                            {{ $user->unreadNotifications->count() }}
                        </span>
                    @endif
                </a>
            </li>

        </ul>

        {{-- ── Compte ── --}}
        <ul class="side_links" data-sub-title="Compte">

            <li class="{{ request()->is('user/profile') ? 'active' : '' }}">
                <a href="{{ route('profile.show') }}">
                    <ion-icon name="settings-outline" class="side-icon"></ion-icon>
                    {{ __('Paramètres du compte') }}
                </a>
            </li>

            <li class="{{ request()->is('mon-espace/terms') ? 'active' : '' }}">
                <a href="{{ route('dashboard.terms') }}">
                    <ion-icon name="document-outline" class="side-icon"></ion-icon>
                    {{ __("Conditions d'utilisation") }}
                </a>
            </li>

            <li class="{{ request()->is('mon-espace/privacy') ? 'active' : '' }}">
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
