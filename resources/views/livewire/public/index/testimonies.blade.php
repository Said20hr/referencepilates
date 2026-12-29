<div>
    @if (count($testimonies) > 0)
        <section class="rp-section rp-section--white">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="flex flex-col xl:flex-row gap-16 xl:gap-24">

                    {{-- Left: Title --}}
                    <div class="xl:w-5/12 w-full flex flex-col justify-center rp-testimonies__left sr-left sr-d1">
                        <p class="rp-label rp-label--brown mb-5"><x-edit key="home.testi.label">Témoignages</x-edit></p>
                        <h2 class="rp-heading rp-heading--md mb-6">
                            <x-edit key="home.testi.title">Des expériences qui<br>
                            <em class="rp-em rp-em--teal">parlent d'elles-mêmes</em></x-edit>
                        </h2>
                        <div class="rp-rule mb-6"></div>
                        <p class="rp-body-text">
                            <x-edit key="home.testi.text">Découvrez les témoignages de celles et ceux qui ont choisi de nous faire confiance
                            et qui ont transformé leur pratique.</x-edit>
                        </p>
                    </div>

                    {{-- Right: Testimonial Slider --}}
                    <div class="xl:w-7/12 w-full relative sr-right sr-d2"
                         x-data="{
                         active: 0,
                         total: {{ count($testimonies) }},
                         realTotal: {{ count($testimonies) }},
                         dragging: false,
                         startX: 0,
                         dragOffset: 0,
                         transitioning: true,
                         autoSlideInterval: null,

                         init() { this.startAutoSlide(); },

                         startAutoSlide() {
                             if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                             this.autoSlideInterval = setInterval(() => this.next(), 5000);
                         },
                         stopAutoSlide() {
                             clearInterval(this.autoSlideInterval);
                         },

                         next() {
                             this.transitioning = true;
                             this.active++;
                             if (this.active === this.realTotal + 1) {
                                 setTimeout(() => { this.transitioning = false; this.active = 1; }, 500);
                             }
                         },

                         goTo(index) {
                             this.transitioning = true;
                             this.active = index + 1;
                             this.stopAutoSlide();
                             this.startAutoSlide();
                         },

                         onDragStart(e) {
                             this.dragging = true;
                             this.startX = e.touches ? e.touches[0].clientX : e.clientX;
                             this.dragOffset = 0;
                             this.stopAutoSlide();
                         },
                         onDragMove(e) {
                             if (!this.dragging) return;
                             const currentX = e.touches ? e.touches[0].clientX : e.clientX;
                             this.dragOffset = currentX - this.startX;
                         },
                         onDragEnd() {
                             if (!this.dragging) return;
                             this.dragging = false;
                             if (this.dragOffset < -60) this.next();
                             this.dragOffset = 0;
                             this.startAutoSlide();
                         },

                         currentDot() {
                             if (this.active === 0) return this.realTotal - 1;
                             if (this.active === this.realTotal + 1) return 0;
                             return this.active - 1;
                         }
                     }"
                         x-init="active = 1"
                         @mousedown="onDragStart($event)"
                         @mousemove="onDragMove($event)"
                         @mouseup="onDragEnd()"
                         @mouseleave="onDragEnd()"
                         @touchstart="onDragStart($event)"
                         @touchmove="onDragMove($event)"
                         @touchend="onDragEnd()"
                         :class="dragging ? 'rp-testimonies__track--grabbing' : 'rp-testimonies__track--grab'"
                    >

                        {{-- Sliding track --}}
                        <div class="overflow-hidden w-full">
                            <div
                                class="flex"
                                :class="transitioning ? 'rp-testimonies__slide-transition' : ''"
                                :style="`transform: translateX(calc(-${active * 100}% + ${dragOffset}px))`"
                            >

                                {{-- Clone of LAST slide --}}
                                @php $last = $testimonies->last(); @endphp
                                <div class="rp-testimony min-w-full select-none">
                                    <img src="{{ asset('guest/img/icons/quotes.png') }}"
                                         alt="quote" class="rp-testimony__quote-icon">
                                    <p class="rp-testimony__text">{{ $last->description }}</p>
                                    <div class="rp-testimony__author">
                                        @if($last->testimony_photo_url)
                                            <img src="{{ asset('storage') }}/{{ $last->testimony_photo_url }}"
                                                 alt="{{ $last->firstName }}"
                                                 class="rp-testimony__avatar">
                                        @else
                                            <img src="{{ asset('clients/assets/images/anonymos_person.png') }}"
                                                 alt="anonymous"
                                                 class="rp-testimony__avatar">
                                        @endif
                                        <div>
                                            <div class="rp-testimony__name">
                                                {{ $last->firstName . ' ' . $last->lastName }}
                                                <div class="rp-testimony__stars">
                                                    @for($i = 0; $i < $last->rating; $i++)
                                                        <svg class="rp-testimony__star" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    @endfor
                                                </div>
                                            </div>
                                            <span class="rp-testimony__role">Membre</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Real slides --}}
                                @foreach($testimonies as $testimony)
                                    <div class="rp-testimony min-w-full select-none">
                                        <img src="{{ asset('guest/img/icons/quotes.png') }}"
                                             alt="quote" class="rp-testimony__quote-icon">
                                        <p class="rp-testimony__text">{{ $testimony->description }}</p>
                                        <div class="rp-testimony__author">
                                            @if($testimony->testimony_photo_url)
                                                <img src="{{ asset('storage') }}/{{ $testimony->testimony_photo_url }}"
                                                     alt="{{ $testimony->firstName }}"
                                                     class="rp-testimony__avatar">
                                            @else
                                                <img src="{{ asset('clients/assets/images/anonymos_person.png') }}"
                                                     alt="anonymous"
                                                     class="rp-testimony__avatar">
                                            @endif
                                            <div>
                                                <div class="rp-testimony__name">
                                                    {{ $testimony->firstName . ' ' . $testimony->lastName }}
                                                    <div class="rp-testimony__stars">
                                                        @for($i = 0; $i < $testimony->rating; $i++)
                                                            <svg class="rp-testimony__star" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                        @endfor
                                                    </div>
                                                </div>
                                                <span class="rp-testimony__role">Membre</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Clone of FIRST slide --}}
                                @php $first = $testimonies->first(); @endphp
                                <div class="rp-testimony min-w-full select-none">
                                    <img src="{{ asset('guest/img/icons/quotes.png') }}"
                                         alt="quote" class="rp-testimony__quote-icon">
                                    <p class="rp-testimony__text">{{ $first->description }}</p>
                                    <div class="rp-testimony__author">
                                        @if($first->testimony_photo_url)
                                            <img src="{{ asset('storage') }}/{{ $first->testimony_photo_url }}"
                                                 alt="{{ $first->firstName }}"
                                                 class="rp-testimony__avatar">
                                        @else
                                            <img src="{{ asset('clients/assets/images/anonymos_person.png') }}"
                                                 alt="anonymous"
                                                 class="rp-testimony__avatar">
                                        @endif
                                        <div>
                                            <div class="rp-testimony__name">
                                                {{ $first->firstName . ' ' . $first->lastName }}
                                                <div class="rp-testimony__stars">
                                                    @for($i = 0; $i < $first->rating; $i++)
                                                        <svg class="rp-testimony__star" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    @endfor
                                                </div>
                                            </div>
                                            <span class="rp-testimony__role">Membre</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- Dot navigation --}}
                        <div class="rp-testimonies__dots">
                            @foreach($testimonies as $index => $testimony)
                                <button
                                    @click="goTo({{ $index }})"
                                    class="rp-testimonies__dot"
                                    :class="currentDot() === {{ $index }}
                                ? 'rp-testimonies__dot--active'
                                : 'rp-testimonies__dot--inactive'"
                                ></button>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        </section>
    @endif
</div>
