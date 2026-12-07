<div class="sidebar" style="background:#faf6f1;border-right:0.5px solid #e8ddd0;">
    <div class="sidebar_inner" data-simplebar>

        @php
            $user        = auth()->user();
            $isAdmin     = $user->role_id === 1;
            $sidebarPlan = \App\Models\Plan::first();

            $hasVip = $user->vip > 0 &&
                      $user->vip > \Carbon\Carbon::parse($user->created_at)->diffInDays(now());

            $hasAccess = $isAdmin || $hasVip || ($sidebarPlan && Blade::check('StripeSubscribe', $sidebarPlan));
        @endphp

        {{-- ── Pratique ── --}}
        <ul class="side_links" data-sub-title="Pratique">

            @if($hasAccess)

                <li class="{{ request()->is('mon-espace/courses*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.courses.index') }}">
                        <ion-icon name="play-circle" class="side-icon" style="background:#5a9e96;color:#fff;"></ion-icon>
                        <span>{{ __('Vidéos') }}</span>
                    </a>
                </li>

                <li class="{{ request()->is('mon-espace/calendar') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.calendar') }}">
                        <ion-icon name="calendar-outline" class="side-icon" style="background:#90cdc5;color:#fff;"></ion-icon>
                        <span>{{ __('Mon programme') }}</span>
                    </a>
                </li>

            @else

                <li class="opacity-40 pointer-events-none select-none">
                    <a href="#">
                        <ion-icon name="play-circle" class="side-icon" style="background:#5a9e96;color:#fff;"></ion-icon>
                        <span>{{ __('Vidéos') }}</span>
                        <ion-icon name="lock-closed-outline" class="ml-auto text-xs" style="color:#b3a394;"></ion-icon>
                    </a>
                </li>

                <li class="opacity-40 pointer-events-none select-none">
                    <a href="#">
                        <ion-icon name="calendar-outline" class="side-icon" style="background:#90cdc5;color:#fff;"></ion-icon>
                        <span>{{ __('Mon programme') }}</span>
                        <ion-icon name="lock-closed-outline" class="ml-auto text-xs" style="color:#b3a394;"></ion-icon>
                    </a>
                </li>

            @endif

        </ul>

        {{-- ── Mon espace ── --}}
        <ul class="side_links" data-sub-title="Mon espace">

            @if($hasAccess)

                <li class="{{ request()->is('mon-espace/categories*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.categories') }}">
                        <ion-icon name="grid-outline" class="side-icon" style="background:#c8a96a;color:#fff;"></ion-icon>
                        <span>{{ __('Catégories') }}</span>
                    </a>
                </li>

                <li class="{{ request()->is('mon-espace/progress*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.progress')}}">
                        <ion-icon name="trending-up-outline" class="side-icon" style="background:#6b4c38;color:#fff;"></ion-icon>
                        <span>{{ __('Ma progression') }}</span>
                    </a>
                </li>

                <li class="{{ request()->is('mon-espace/billing*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.billing.index') }}">
                        <ion-icon name="card-outline" class="side-icon" style="background:#5a9e96;color:#fff;"></ion-icon>
                        <span>{{ __('Mon abonnement') }}</span>
                    </a>
                </li>

                <li class="{{ request()->is('mon-espace/historique*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.historique.index') }}">
                        <ion-icon name="wallet-outline" class="side-icon" style="background:#3d7b74;color:#fff;"></ion-icon>
                        <span>{{ __('Historique de paiements') }}</span>
                    </a>
                </li>

            @else

                <li class="{{ request()->is('mon-espace/billing*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.billing.index') }}">
                        <ion-icon name="card-outline" class="side-icon" style="background:#5a9e96;color:#fff;"></ion-icon>
                        <span>{{ __('Mon abonnement') }}</span>
                        <span class="ml-auto text-xs font-bold px-1.5 py-0.5 rounded-full leading-none"
                              style="background:#c8a96a;color:#fff;">!</span>
                    </a>
                </li>

            @endif

        </ul>

        {{-- ── Assistance ── --}}
        <ul class="side_links" data-sub-title="Assistance">

            <li class="{{ request()->is('mon-espace/faq') ? 'active' : '' }}">
                <a href="{{ route('dashboard.faq') }}">
                    <ion-icon name="help-circle-outline" class="side-icon" style="background:#c8a96a;color:#fff;"></ion-icon>
                    <span>Questions fréquentes</span>
                </a>
            </li>

            <li class="{{ request()->is('mon-espace/contacts*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.contacts.index') }}">
                    <ion-icon name="mail-outline" class="side-icon" style="background:#5a9e96;color:#fff;"></ion-icon>
                    <span>{{ __('Support & Contact') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('mon-espace/notifications*') ? 'active' : '' }}">
                <a href="#">
                    <ion-icon name="notifications-outline" class="side-icon" style="background:#90cdc5;color:#fff;"></ion-icon>
                    <span>{{ __('Notifications') }}</span>
                    @if($user->unreadNotifications && $user->unreadNotifications->count() > 0)
                        <span class="ml-auto text-xs font-bold px-1.5 py-0.5 rounded-full leading-none"
                              style="background:#5a9e96;color:#fff;">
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
                    <ion-icon name="settings-outline" class="side-icon" style="color:#7a6558;"></ion-icon>
                    {{ __('Paramètres du compte') }}
                </a>
            </li>

            <li class="{{ request()->is('mon-espace/terms') ? 'active' : '' }}">
                <a href="{{ route('terms') }}">
                    <ion-icon name="document-outline" class="side-icon" style="color:#7a6558;"></ion-icon>
                    {{ __("Conditions d'utilisation") }}
                </a>
            </li>

            <li class="{{ request()->is('mon-espace/privacy') ? 'active' : '' }}">
                <a href="{{ route('privacy') }}">
                    <ion-icon name="document-text-outline" class="side-icon" style="color:#7a6558;"></ion-icon>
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
