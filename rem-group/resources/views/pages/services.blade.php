@extends('layouts.app')

@section('title', __('site.services.meta_title'))

@section('content')

{{-- Hero --}}
<section class="page-hero">
    <div class="container">
        <p class="eyebrow eyebrow-light" data-reveal>{{ __('site.services.hero_eyebrow') }}</p>
        <h1 data-reveal data-reveal-delay="100">{{ __('site.services.hero_title') }}</h1>
        <p class="lead lead-light" data-reveal data-reveal-delay="200">{{ __('site.services.hero_text') }}</p>
    </div>
</section>

{{-- For owners --}}
<div class="container section" style="padding-bottom: 0;">
    <h2 class="services-group-heading">{{ __('site.services.owners_heading') }}</h2>
</div>

@php
$ownerServices = ['short_term','long_term','renovation','furnishing','cleaning','checks','rendering'];
@endphp

@foreach ($ownerServices as $idx => $key)
@php $s = __('site.services.' . $key); $flip = $idx % 2 !== 0; @endphp
<section class="service-section" id="{{ str_replace('_', '-', $key) }}" data-reveal>
    <div class="container">
        <div class="service-grid {{ $flip ? 'flip' : '' }}">
            <div class="service-copy">
                <span class="service-tag">{{ $s['tag'] }}</span>
                <h2>{{ $s['title'] }}</h2>
                <p class="service-what">{{ $s['what'] }}</p>
                <blockquote class="service-who">{{ $s['who'] }}</blockquote>
                <span class="service-price">{{ $s['price_note'] }}</span>
                <div style="margin-top: 28px;">
                    <a href="{{ route('contact') }}?service={{ str_replace('_', '-', $key) }}" class="btn btn-dark">{{ $s['cta'] }}</a>
                </div>
            </div>
            <div class="service-steps">
                <div class="service-step">
                    <span class="service-step-num">1</span>
                    <div>
                        <h4>{{ $s['step1_title'] }}</h4>
                        <p>{{ $s['step1_text'] }}</p>
                    </div>
                </div>
                <div class="service-step">
                    <span class="service-step-num">2</span>
                    <div>
                        <h4>{{ $s['step2_title'] }}</h4>
                        <p>{{ $s['step2_text'] }}</p>
                    </div>
                </div>
                <div class="service-step">
                    <span class="service-step-num">3</span>
                    <div>
                        <h4>{{ $s['step3_title'] }}</h4>
                        <p>{{ $s['step3_text'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endforeach

{{-- For property seekers --}}
<div class="container" style="padding-top: clamp(64px,9vw,112px);">
    <h2 class="services-group-heading">{{ __('site.services.seekers_heading') }}</h2>
</div>

@foreach (['sales','cars'] as $idx => $key)
@php $s = __('site.services.' . $key); $flip = $idx % 2 !== 0; @endphp
<section class="service-section" id="{{ $key }}" data-reveal>
    <div class="container">
        <div class="service-grid {{ $flip ? 'flip' : '' }}">
            <div class="service-copy">
                <span class="service-tag">{{ $s['tag'] }}</span>
                <h2>{{ $s['title'] }}</h2>
                <p class="service-what">{{ $s['what'] }}</p>
                <blockquote class="service-who">{{ $s['who'] }}</blockquote>
                <span class="service-price">{{ $s['price_note'] }}</span>
                <div style="margin-top: 28px;">
                    <a href="{{ route('contact') }}?service={{ $key }}" class="btn btn-dark">{{ $s['cta'] }}</a>
                </div>
            </div>
            <div class="service-steps">
                <div class="service-step">
                    <span class="service-step-num">1</span>
                    <div>
                        <h4>{{ $s['step1_title'] }}</h4>
                        <p>{{ $s['step1_text'] }}</p>
                    </div>
                </div>
                <div class="service-step">
                    <span class="service-step-num">2</span>
                    <div>
                        <h4>{{ $s['step2_title'] }}</h4>
                        <p>{{ $s['step2_text'] }}</p>
                    </div>
                </div>
                <div class="service-step">
                    <span class="service-step-num">3</span>
                    <div>
                        <h4>{{ $s['step3_title'] }}</h4>
                        <p>{{ $s['step3_text'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endforeach

{{-- Property care calendar --}}
<section class="section calendar-section" data-reveal>
    <div class="container">
        <div class="section-head">
            <h2>{{ __('site.services.calendar_heading') }}</h2>
            <p class="lead">{{ __('site.services.calendar_intro') }}</p>
        </div>

        <div class="calendar-controls" data-calendar>
            <div>
                <label class="cal-label" for="cal-type">{{ __('site.services.calendar_type_label') }}</label>
                <select class="cal-select" id="cal-type" data-cal-type>
                    <option value="short">{{ __('site.services.calendar_type_short') }}</option>
                    <option value="long">{{ __('site.services.calendar_type_long') }}</option>
                    <option value="empty">{{ __('site.services.calendar_type_empty') }}</option>
                </select>
            </div>
            <label class="cal-toggle">
                <input type="checkbox" data-cal-abroad>
                {{ __('site.services.calendar_abroad_label') }}
            </label>
        </div>

        @php
        $months = __('site.services.calendar_months');
        $windowItems = __('site.windows.items');
        $services = [
            'management' => __('site.nav.services'),
            'cleaning'   => $windowItems[4]['title'],
            'renovation' => $windowItems[2]['title'],
            'checks'     => $windowItems[5]['title'],
        ];
        @endphp

        <div class="calendar-grid" data-calendar>
            <div></div>
            @foreach ($months as $m)
            <div class="cal-month-header">{{ $m }}</div>
            @endforeach

            @foreach ($services as $serviceKey => $serviceLabel)
            <div class="cal-row-label">{{ $serviceLabel }}</div>
            @for ($m = 0; $m < 12; $m++)
            <div class="cal-cell" data-cal-cell data-cal-service="{{ $serviceKey }}" data-cal-month="{{ $m }}"></div>
            @endfor
            @endforeach
        </div>
    </div>
</section>

{{-- Before / After slider --}}
<section class="section slider-section" data-reveal>
    <div class="container" style="max-width: 860px;">
        <div class="section-head center" style="color: var(--cream);">
            <h2>{{ __('site.services.slider_heading') }}</h2>
            <p class="lead lead-light">{{ __('site.services.slider_intro') }}</p>
        </div>

        <div class="ba-slider" data-ba-slider>
            {{-- Placeholder images — replace with real project photos --}}
            <div class="ba-after" style="background: #3a2a22; aspect-ratio:16/9; display:flex; align-items:center; justify-content:center; color: rgba(243,235,225,0.3); font-size:0.85rem; text-align:center; padding:24px;">
                After — real project photo to be added
            </div>
            <div class="ba-before-wrap">
                <div class="ba-before" style="background: #241913; display:flex; align-items:center; justify-content:center; color: rgba(243,235,225,0.2); font-size:0.85rem; text-align:center; padding:24px;">
                    Before — real project photo to be added
                </div>
            </div>
            <div class="ba-handle" aria-label="{{ __('site.services.slider_drag_hint') }}"></div>
            <div class="ba-labels">
                <span>Before</span>
                <span>After</span>
            </div>
        </div>
        <p class="ba-hint">{{ __('site.services.slider_drag_hint') }}</p>
        <p class="ba-placeholder-note">Placeholder — real renovation photographs replace this once available from REM.</p>
    </div>
</section>

{{-- FAQ --}}
<section class="section" data-reveal>
    <div class="container">
        <div class="section-head center">
            <h2>{{ __('site.services.faq_heading') }}</h2>
        </div>
        <div class="faq-list">
            @foreach (__('site.services.faq') as $i => $item)
            <div class="faq-item">
                <button class="faq-btn" type="button" aria-expanded="false" aria-controls="faq-answer-{{ $i }}">
                    {{ $item['q'] }}
                    <span class="faq-icon" aria-hidden="true"></span>
                </button>
                <div class="faq-answer" id="faq-answer-{{ $i }}" role="region">
                    <div class="faq-answer-inner">{{ $item['a'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Guest welcome guide --}}
<section class="section guest-guide-section" data-reveal>
    <div class="container">
        <div class="guest-guide-wrap">
            <div>
                <h2>{{ __('site.services.guest_guide_heading') }}</h2>
                <p class="lead" style="margin-top:16px;">{{ __('site.services.guest_guide_intro') }}</p>
                <div style="margin-top: 32px;">
                    <a href="{{ route('contact') }}?service=short-term" class="btn btn-dark">{{ __('site.services.short_term.cta') }}</a>
                </div>
            </div>

            <div data-guest-guide>
                <div class="phone-mockup">
                    <div class="phone-notch"></div>
                    <div class="phone-screen-title">{{ __('site.nav.home') }}</div>
                    <div class="phone-screen-sub">REM Group · Skopje</div>
                    <div class="phone-tab-row">
                        <div class="phone-tab is-active" data-tab="0">{{ __('site.services.guest_guide_checkin') }}</div>
                        <div class="phone-tab" data-tab="1">{{ __('site.services.guest_guide_rules') }}</div>
                        <div class="phone-tab" data-tab="2">{{ __('site.services.guest_guide_tips') }}</div>
                    </div>
                    <div class="phone-content">
                        <ul class="phone-content-panel is-active">
                            @if (app()->getLocale() === 'mk')
                            <li>Пристигнете меѓу 15:00 и 23:00</li>
                            <li>Клучот е во кутијата за клучеви</li>
                            <li>Код: 1234</li>
                            <li>Паркирањето е бесплатно во дворот</li>
                            <li>WiFi: REM_Guest / remgroup2024</li>
                            @else
                            <li>Check-in between 15:00 and 23:00</li>
                            <li>Key is in the lockbox</li>
                            <li>Code: 1234</li>
                            <li>Free parking in the courtyard</li>
                            <li>WiFi: REM_Guest / remgroup2024</li>
                            @endif
                        </ul>
                        <ul class="phone-content-panel">
                            @if (app()->getLocale() === 'mk')
                            <li>Без пушење внатре</li>
                            <li>Без домашни миленичиња</li>
                            <li>Тишина по 23:00</li>
                            <li>Оставете ги клучевите на масата при заминување</li>
                            @else
                            <li>No smoking indoors</li>
                            <li>No pets</li>
                            <li>Quiet after 23:00</li>
                            <li>Leave keys on the table on departure</li>
                            @endif
                        </ul>
                        <ul class="phone-content-panel">
                            @if (app()->getLocale() === 'mk')
                            <li>Плоштад Македонија — 8 мин пешки</li>
                            <li>Пазар — 12 мин пешки</li>
                            <li>Ресторан Оазис — препорачан</li>
                            <li>Такси: Lotus или Golden Taxi</li>
                            @else
                            <li>Macedonia Square — 8 min walk</li>
                            <li>The Bazaar — 12 min walk</li>
                            <li>Oasis Restaurant — recommended</li>
                            <li>Taxi: Lotus or Golden Taxi</li>
                            @endif
                        </ul>
                    </div>
                </div>
                <p class="phone-note">{{ __('site.services.guest_guide_note') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="section section-cta">
    <div class="container">
        <div class="cta-card">
            <h2>{{ __('site.cta.title') }}</h2>
            <p>{{ __('site.cta.text') }}</p>
            <div class="cta-actions">
                <a href="{{ route('contact') }}" class="btn btn-blue">{{ __('site.cta.primary') }}</a>
                <a href="{{ route('properties') }}" class="btn btn-ghost">{{ __('site.cta.secondary') }}</a>
            </div>
        </div>
    </div>
</section>

@endsection
