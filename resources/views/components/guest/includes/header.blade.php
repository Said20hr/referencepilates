<header
    x-data="{ scrolled: window.scrollY > 0, isOpen: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY >= 40 })"
    @click.away="isOpen = false"
>
    @php
        $isHome = request()->is('/')
            || request()->is('videos')
            || request()->is('qui-sommes-nous')
            || request()->is('contactez-nous')
            || request()->is('terms')
            || request()->is('policy')
            || request()->is('privacy')
            || request()->is('login')
            || request()->is('checkout')
            || request()->is('register')
            || request()->is('email/*')
            || request()->is('forgot-password')
            || request()->is('reset-password/*')
            || request()->is('two-factor-challenge');
    @endphp

    <nav
        class="rp-nav"
        :class="scrolled || isOpen ? 'rp-nav--scrolled' : 'rp-nav--top'"
    >
        <div class="container mx-auto flex items-center justify-between px-6 xl:px-0 py-4">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center">
                @if($isHome)
                    <img
                        :src="scrolled
                            ? '{{ asset('guest/img/logo/black.png') }}'
                            : '{{ asset('guest/img/logo/logo.svg') }}'"
                        alt="Référence Pilates"
                        class="rp-nav__logo"
                    >
                @else
                    <img
                        src="{{ asset('guest/img/logo/black.png') }}"
                        alt="Référence Pilates"
                        class="rp-nav__logo"
                    >
                @endif
            </a>

            {{-- Desktop nav --}}
            <ul class="rp-nav__links">
                <li>
                    <a href="{{ route('home') }}"
                       class="rp-nav__link"
                       :class="@if($isHome) scrolled
                           ? '{{ request()->is('/') ? 'rp-nav__link--active-dark' : 'rp-nav__link--dark' }}'
                           : '{{ request()->is('/') ? 'rp-nav__link--active-light' : 'rp-nav__link--light' }}'
                       @else '{{ request()->is('/') ? 'rp-nav__link--active-dark' : 'rp-nav__link--dark' }}' @endif">
                        Accueil
                    </a>
                </li>
                <li>
                    <a href="{{ route('videos') }}"
                       class="rp-nav__link"
                       :class="@if($isHome) scrolled
                           ? '{{ request()->is('videos') ? 'rp-nav__link--active-dark' : 'rp-nav__link--dark' }}'
                           : '{{ request()->is('videos') ? 'rp-nav__link--active-light' : 'rp-nav__link--light' }}'
                       @else '{{ request()->is('videos') ? 'rp-nav__link--active-dark' : 'rp-nav__link--dark' }}' @endif">
                        Nos vidéos
                    </a>
                </li>
                <li>
                    <a href="{{ route('who-we-are') }}"
                       class="rp-nav__link"
                       :class="@if($isHome) scrolled
                           ? '{{ request()->is('qui-sommes-nous') ? 'rp-nav__link--active-dark' : 'rp-nav__link--dark' }}'
                           : '{{ request()->is('qui-sommes-nous') ? 'rp-nav__link--active-light' : 'rp-nav__link--light' }}'
                       @else '{{ request()->is('qui-sommes-nous') ? 'rp-nav__link--active-dark' : 'rp-nav__link--dark' }}' @endif">
                        Qui sommes-nous
                    </a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                       class="rp-nav__link"
                       :class="@if($isHome) scrolled
                           ? '{{ request()->is('contactez-nous') ? 'rp-nav__link--active-dark' : 'rp-nav__link--dark' }}'
                           : '{{ request()->is('contactez-nous') ? 'rp-nav__link--active-light' : 'rp-nav__link--light' }}'
                       @else '{{ request()->is('contactez-nous') ? 'rp-nav__link--active-dark' : 'rp-nav__link--dark' }}' @endif">
                        Contactez-nous
                    </a>
                </li>
            </ul>

            {{-- Desktop CTA --}}
            <div class="rp-nav__actions">
                @guest
                    <a href="{{ route('login') }}"
                       class="rp-nav__cta mr-3"
                       :class="@if($isHome) scrolled ? 'rp-nav__cta--dark' : 'rp-nav__cta--light' @else 'rp-nav__cta--dark' @endif">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}"
                       class="rp-btn rp-btn--teal"
                       style="padding-top: 0.5rem; padding-bottom: 0.5rem;">
                        <span class="rp-btn__main" style="font-size: 0.8rem;">Rejoindre</span>
                    </a>
                @endguest
                @auth
                        <a href="{{ route('dashboard.dashboard') }}"
                           class="rp-btn rp-btn--teal mr-4"
                           style="padding-top: 0.6rem; padding-bottom: 0.6rem; border-radius: 50rem;">
                            <span class="rp-btn__main" style="font-size: 0.7rem;">       Espace client</span>
                        </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rp-nav__cta"
                                :class="@if($isHome) scrolled ? 'rp-nav__cta--dark' : 'rp-nav__cta--light' @else 'rp-nav__cta--dark' @endif">
                            Se déconnecter
                        </button>
                    </form>
                @endauth
            </div>

            {{-- Mobile burger --}}
            <button
                @click="isOpen = !isOpen"
                class="rp-nav__burger"
                :class="@if($isHome) scrolled || isOpen ? 'rp-nav__burger--dark' : 'rp-nav__burger--light' @else 'rp-nav__burger--dark' @endif"
                aria-label="Menu"
            >
                <svg width="22" height="22" viewBox="0 0 20 20" fill="none">
                    <path d="M0 3h20M0 10h20M0 17h20" stroke-width="2" stroke="currentColor"/>
                </svg>
            </button>

        </div>

        {{-- Mobile menu --}}
        <div
            x-show="isOpen"
            x-transition:enter="rp-nav__mobile-enter"
            x-transition:enter-start="rp-nav__mobile-enter-start"
            x-transition:enter-end="rp-nav__mobile-enter-end"
            x-transition:leave="rp-nav__mobile-enter"
            x-transition:leave-start="rp-nav__mobile-enter-end"
            x-transition:leave-end="rp-nav__mobile-enter-start"
            class="rp-nav__mobile"
            style="display:none;"
        >
            <div class="rp-nav__mobile-divider"></div>
            <ul class="rp-nav__mobile-links">
                <li><a href="{{ route('home') }}"       class="rp-nav__mobile-link {{ request()->is('/') ? 'rp-nav__mobile-link--active' : '' }}">Accueil</a></li>
                <li><a href="{{ route('videos') }}"     class="rp-nav__mobile-link {{ request()->is('videos') ? 'rp-nav__mobile-link--active' : '' }}">Nos vidéos</a></li>
                <li><a href="{{ route('who-we-are') }}" class="rp-nav__mobile-link {{ request()->is('qui-sommes-nous') ? 'rp-nav__mobile-link--active' : '' }}">Qui sommes-nous</a></li>
                <li><a href="{{ route('contact') }}"    class="rp-nav__mobile-link {{ request()->is('contactez-nous') ? 'rp-nav__mobile-link--active' : '' }}">Contactez-nous</a></li>
            </ul>
            <div class="rp-nav__mobile-cta">
                @guest
                    <a href="{{ route('register') }}" class="rp-btn rp-btn--teal rp-btn--full">
                        <span class="rp-btn__main">Rejoindre</span>
                        <span class="rp-btn__sub">14 jours gratuits · Sans engagement</span>
                    </a>
                    <a href="{{ route('login') }}" class="rp-btn rp-btn--outline rp-btn--tall">
                        Se connecter
                    </a>
                @endguest
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rp-btn rp-btn--outline rp-btn--tall w-full">
                            Se déconnecter
                        </button>
                    </form>
                @endauth
            </div>
        </div>

    </nav>
</header>
