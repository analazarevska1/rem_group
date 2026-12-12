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

            <a class="hero-invest" href="{{ route('invest.login', ['locale' => app()->getLocale()]) }}" data-reveal data-reveal-delay="600">
                {{ __('site.hero.invest') }} <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="hero-art">
            <div class="building" data-building>
                <svg class="building-svg" viewBox="0 0 420 470" role="group" aria-label="{{ __('site.windows.hint') }}">
                    <rect class="b-side" x="0" y="190" width="46" height="250"/>
                    <rect class="b-side" x="374" y="150" width="46" height="290"/>
                    <rect class="b-roof" x="30" y="40" width="360" height="22"/>
                    <rect class="b-wall" x="40" y="62" width="340" height="378"/>
                    @foreach (__('site.windows.items') as $i => $w)
                    <g class="b-window" data-window tabindex="0" role="button" aria-label="{{ $w['title'] }}"
                       data-key="{{ $w['key'] }}" data-title="{{ $w['title'] }}" data-text="{{ $w['text'] }}" data-href="{{ route('services') }}#{{ $w['key'] }}"
                       transform="translate({{ 70 + ($i % 3) * 102 }} {{ 90 + intdiv($i, 3) * 92 }})">
                        <rect class="b-pane" width="76" height="66" rx="2"/>
                        <path class="b-bar" d="M38 0 V66 M0 33 H76"/>
                        <rect class="b-hit" width="76" height="66"/>
                    </g>
                    @endforeach
                    <rect class="b-door" x="180" y="372" width="60" height="68"/>
                    <rect class="b-ground" x="0" y="440" width="420" height="30"/>
                </svg>

                <div class="building-caption" aria-live="polite">
                    <p class="caption-hint" data-caption-hint>{{ __('site.windows.hint') }}</p>
                    <h2 class="caption-title" data-caption-title></h2>
                    <p class="caption-text" data-caption-text></p>
                    <a class="caption-link" data-caption-link href="{{ route('services') }}">{{ __('site.windows.open') }} <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-cue" aria-hidden="true"><span></span></div>
</section>
