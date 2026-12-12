@extends('layouts.app')

@section('title', __('site.properties.meta_title'))

@section('content')

{{-- Hero --}}
<section class="page-hero">
    <div class="container">
        <p class="eyebrow eyebrow-light" data-reveal>{{ __('site.properties.hero_eyebrow') }}</p>
        <h1 data-reveal data-reveal-delay="100">{{ __('site.properties.hero_title') }}</h1>
        <p class="lead lead-light" data-reveal data-reveal-delay="200">{{ __('site.properties.hero_text') }}</p>
    </div>
</section>

<section class="section">
    <div class="container">

        {{-- Filters --}}
        <div class="filter-bar" role="group" aria-label="Filter properties" data-filter-bar>
            <button class="filter-btn is-active" type="button" data-filter="all">{{ __('site.properties.filter_all') }}</button>
            <button class="filter-btn" type="button" data-filter="buy">{{ __('site.properties.filter_buy') }}</button>
            <button class="filter-btn" type="button" data-filter="rent">{{ __('site.properties.filter_rent') }}</button>
            <button class="filter-btn" type="button" data-filter="short">{{ __('site.properties.filter_short') }}</button>
        </div>

        <div class="properties-grid">
            @foreach ($properties as $p)
            @php
            $locale = app()->getLocale();
            $title = $locale === 'mk' ? $p['title_mk'] : $p['title_en'];
            $desc  = $locale === 'mk' ? $p['desc_mk']  : $p['desc_en'];
            $typeLabel = match($p['type']) {
                'buy'   => __('site.properties.filter_buy'),
                'rent'  => __('site.properties.filter_rent'),
                'short' => __('site.properties.filter_short'),
                default => $p['type'],
            };
            $priceStr = $p['type'] === 'buy'
                ? '€' . number_format($p['price'], 0, '.', ' ')
                : '€' . $p['price'] . ($p['type'] === 'short' ? __('site.properties.per_night') : __('site.properties.per_month'));
            @endphp
            <article class="property-card" data-property-type="{{ $p['type'] }}" data-reveal>
                <div class="property-image">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="M21 15l-5-5L5 21"/>
                    </svg>
                    {{ $locale === 'mk' ? 'Фотографија доаѓа наскоро' : 'Photo to be added' }}
                </div>
                <div class="property-body">
                    <span class="property-type-tag">{{ $typeLabel }}</span>
                    <h2 class="property-title">{{ $title }}</h2>
                    <div class="property-meta">
                        @if ($p['bedrooms'] > 0)
                        <span>{{ trans_choice('site.properties.bedrooms', $p['bedrooms'], ['n' => $p['bedrooms']]) }}</span>
                        @endif
                        <span>{{ $p['size'] }} {{ __('site.properties.size_unit') }}</span>
                        <span>{{ $p['city'] }}</span>
                    </div>
                    <p class="property-desc">{{ $desc }}</p>
                    <div class="property-price">
                        @if ($p['type'] === 'buy'){{ __('site.properties.from') }} @endif{{ $priceStr }}
                        @if ($p['type'] !== 'buy')<small>/ {{ $p['type'] === 'short' ? __('site.properties.filter_short') : __('site.properties.filter_rent') }}</small>@endif
                    </div>
                    <a href="{{ route('contact') }}?property={{ urlencode($title) }}&service={{ $p['type'] === 'buy' ? 'sales' : ($p['type'] === 'short' ? 'short-term' : 'long-term') }}" class="btn btn-dark btn-sm">{{ __('site.properties.inquire') }}</a>
                </div>
            </article>
            @endforeach
            <div class="no-results" aria-live="polite">{{ __('site.properties.no_results') }}</div>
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
