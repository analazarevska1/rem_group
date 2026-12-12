@extends('layouts.app')

@section('title', __('site.about.meta_title'))

@section('content')

{{-- Hero --}}
<section class="page-hero">
    <div class="container">
        <p class="eyebrow eyebrow-light" data-reveal>{{ __('site.about.hero_eyebrow') }}</p>
        <h1 data-reveal data-reveal-delay="100">{{ __('site.about.hero_title') }}</h1>
        <p class="lead lead-light" data-reveal data-reveal-delay="200">{{ __('site.about.hero_text') }}</p>
    </div>
</section>

{{-- Mission --}}
<section class="section" data-reveal>
    <div class="container">
        <div class="about-mission">
            <div class="about-mission-text">
                <h2>{{ __('site.about.mission_heading') }}</h2>
                <p>{{ __('site.about.mission_text') }}</p>
                <div style="margin-top: 32px;">
                    <a href="{{ route('contact') }}" class="btn btn-dark">{{ __('site.cta.primary') }}</a>
                </div>
            </div>
            <div class="about-photo-placeholder">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <path d="M21 15l-5-5L5 21"/>
                </svg>
                <span>REM office or team photo<br>to be added by client</span>
            </div>
        </div>
    </div>
</section>

{{-- Values --}}
<section class="section section-dark" data-reveal>
    <div class="container">
        <div class="section-head">
            <h2>{{ __('site.about.values_heading') }}</h2>
        </div>
        <div class="values-grid" style="border-color: rgba(243,235,225,0.1); background: rgba(243,235,225,0.1);">
            @foreach (__('site.about.values') as $v)
            <div class="value-item" style="background: rgba(243,235,225,0.04);">
                <h3 style="color: var(--latte);">{{ $v['title'] }}</h3>
                <p style="color: rgba(243,235,225,0.75);">{{ $v['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Companies --}}
<section class="section" data-reveal>
    <div class="container" style="max-width: 860px;">
        <div class="section-head">
            <h2>{{ __('site.about.companies_heading') }}</h2>
            <p class="lead">{{ __('site.about.companies_intro') }}</p>
        </div>
        <div class="companies-list">
            @foreach (__('site.ecosystem.items') as $co)
            <div class="company-row">
                <div class="company-name">{{ $co['name'] }}</div>
                <div>
                    <span class="company-tag">{{ $co['tag'] }}</span>
                    <p class="company-desc">{{ $co['text'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- How the first conversation goes --}}
<section class="section" style="background: var(--cream-2);" data-reveal>
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: clamp(32px,6vw,80px); align-items: start;">
            <div>
                <h2>{{ __('site.about.how_heading') }}</h2>
                <div style="margin-top: 32px;">
                    <a href="{{ route('contact') }}" class="btn btn-dark">{{ __('site.nav.contact') }}</a>
                </div>
            </div>
            <div class="how-steps-list">
                @foreach (__('site.about.how_steps') as $i => $step)
                <div class="how-step">
                    <span class="how-step-num">{{ $i + 1 }}</span>
                    <div>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </div>
                </div>
                @endforeach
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
                <a href="{{ route('services') }}" class="btn btn-ghost">{{ __('site.nav.services') }}</a>
            </div>
        </div>
    </div>
</section>

@endsection
