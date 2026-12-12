<section class="hero" data-hero>
    <div class="hero-bg" aria-hidden="true"></div>

    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow eyebrow-light" data-reveal>{{ __('site.hero.eyebrow') }}</p>

            <h1 class="hero-title">
                <span class="line"><span>{{ __('site.hero.title_1') }}</span></span>
                <span class="line accent"><span>{{ __('site.hero.title_2') }}</span></span>
            </h1>

            <p class="hero-text" data-reveal data-reveal-delay="300">{{ __('site.hero.text') }}</p>

            <div class="doors" data-reveal data-reveal-delay="450">
                <a class="door" href="{{ route('services') }}">
                    <span class="door-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="12" r="4"/><path d="M12 12h9M18 12v3M21 12v2"/></svg>
                    </span>
                    <span class="door-title">{{ __('site.hero.owner_title') }}</span>
                    <span class="door-text">{{ __('site.hero.owner_text') }}</span>
                    <span class="door-cta">{{ __('site.hero.owner_cta') }} <span aria-hidden="true">→</span></span>
                </a>

                <a class="door" href="{{ route('properties') }}">
                    <span class="door-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.2-4.2"/></svg>
                    </span>
                    <span class="door-title">{{ __('site.hero.seeker_title') }}</span>
                    <span class="door-text">{{ __('site.hero.seeker_text') }}</span>
                    <span class="door-cta">{{ __('site.hero.seeker_cta') }} <span aria-hidden="true">→</span></span>
                </a>
            </div>

            <a class="hero-invest" href="{{ route('invest') }}" data-reveal data-reveal-delay="600">
                {{ __('site.hero.invest') }} <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="hero-art" aria-hidden="true">
            <div class="orb" data-parallax data-depth="14"></div>
            <svg class="skyline" data-parallax data-depth="6" viewBox="0 0 600 520" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path class="draw" pathLength="1" style="--i:0" d="M20 470 H590"/>
                <path class="draw" pathLength="1" style="--i:1" d="M40 470 V310 H140 V470"/>
                <path class="draw" pathLength="1" style="--i:2" d="M160 470 V200 H270 V470 M182 200 V176 H248 V200"/>
                <path class="draw" pathLength="1" style="--i:3" d="M290 470 V270 H382 V470"/>
                <path class="draw" pathLength="1" style="--i:4" d="M402 470 V130 H520 V470 M461 130 V84"/>
                <path class="draw" pathLength="1" style="--i:5" d="M540 470 V350 H588 V470"/>
                <g class="windows">
                    <path d="M62 340 H118 M62 370 H118 M62 400 H118 M62 430 H118"/>
                    <path d="M184 236 H246 M184 270 H246 M184 304 H246 M184 338 H246 M184 372 H246 M184 406 H246 M184 440 H246"/>
                    <path d="M312 300 H360 M312 334 H360 M312 368 H360 M312 402 H360 M312 436 H360"/>
                    <path d="M424 170 H498 M424 204 H498 M424 238 H498 M424 272 H498 M424 306 H498 M424 340 H498 M424 374 H498 M424 408 H498 M424 442 H498"/>
                </g>
            </svg>
        </div>
    </div>

    <div class="scroll-cue" aria-hidden="true"><span></span></div>
</section>
