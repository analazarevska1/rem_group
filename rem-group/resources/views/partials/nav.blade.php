<header class="site-header" data-header>
    <div class="container nav">
        <a class="brand" href="{{ route('home') }}" aria-label="REM Group">
            <span class="brand-mark">REM</span>
            <span class="brand-sub">GROUP</span>
        </a>

        <nav class="nav-links" id="primary-nav" aria-label="Main">
            <a href="{{ route('home') }}" class="{{ $routeName === 'home' ? 'is-active' : '' }}">{{ __('site.nav.home') }}</a>
            <a href="{{ route('properties') }}" class="{{ $routeName === 'properties' ? 'is-active' : '' }}">{{ __('site.nav.properties') }}</a>
            <a href="{{ route('services') }}" class="{{ $routeName === 'services' ? 'is-active' : '' }}">{{ __('site.nav.services') }}</a>
            <a href="{{ route('invest.login', ['locale' => app()->getLocale()]) }}" class="{{ str_starts_with($routeName ?? '', 'invest') ? 'is-active' : '' }}">{{ __('site.nav.invest') }}</a>
            <a href="{{ route('about') }}" class="{{ $routeName === 'about' ? 'is-active' : '' }}">{{ __('site.nav.about') }}</a>
            <a href="{{ route('contact') }}" class="{{ $routeName === 'contact' ? 'is-active' : '' }}">{{ __('site.nav.contact') }}</a>
            <a href="{{ route('contact') }}" class="btn btn-blue nav-mobile-cta">{{ __('site.nav.cta') }}</a>
        </nav>

        <div class="nav-actions">
            <div class="lang-switch" role="group" aria-label="{{ __('site.nav.language') }}">
                @foreach ($locales as $code => $info)
                <a href="{{ route($routeName, ['locale' => $code]) }}" lang="{{ $code }}" hreflang="{{ $code }}" title="{{ $info['name'] }}" class="{{ app()->getLocale() === $code ? 'is-active' : '' }}" aria-current="{{ app()->getLocale() === $code ? 'true' : 'false' }}">{{ $info['label'] }}</a>
                @endforeach
            </div>
            <a class="btn btn-blue btn-sm nav-cta" href="{{ route('contact') }}">{{ __('site.nav.cta') }}</a>
            <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="primary-nav" aria-label="{{ __('site.nav.menu') }}">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
