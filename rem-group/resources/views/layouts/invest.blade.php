<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'REM Invest') — REM Invest</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/invest/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/invest/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/invest/layout.css') }}">
    @stack('styles')
</head>
<body class="invest-portal">
    <a class="inv-skip-link" href="#main">{{ __('invest.nav.skip') }}</a>

    @php
        $locale = app()->getLocale();
        $otherLocale = $locale === 'mk' ? 'en' : 'mk';
        $currentRoute = request()->route()->getName();
        $user = auth()->user();

        $navItems = [
            ['route' => 'invest.home',        'icon' => 'home',       'label' => __('invest.nav.home')],
            ['route' => 'invest.investments', 'icon' => 'chart-bar',  'label' => __('invest.nav.investments')],
            ['route' => 'invest.projects',    'icon' => 'building',   'label' => __('invest.nav.projects')],
            ['route' => 'invest.analytics',   'icon' => 'analytics',  'label' => __('invest.nav.analytics')],
            ['route' => 'invest.profile',     'icon' => 'person',     'label' => __('invest.nav.profile')],
        ];
    @endphp

    <div class="inv-shell">
        {{-- Desktop sidebar --}}
        <aside class="inv-sidebar" aria-label="{{ __('invest.nav.sidebar') }}">
            <div class="inv-sidebar__logo">
                <span class="inv-sidebar__logo-name">REM Invest</span>
                <span class="inv-sidebar__logo-sub">{{ __('invest.auth.portal_subtitle') }}</span>
            </div>

            <nav>
                <ul class="inv-sidebar__nav">
                    @foreach($navItems as $item)
                    <li>
                        <a href="{{ route($item['route'], ['locale' => $locale]) }}"
                           class="inv-sidebar__nav-item {{ $currentRoute === $item['route'] ? 'inv-sidebar__nav-item--active' : '' }}"
                           {{ $currentRoute === $item['route'] ? 'aria-current=page' : '' }}>
                            @include('invest.partials.icon', ['name' => $item['icon']])
                            {{ $item['label'] }}
                        </a>
                    </li>
                    @endforeach

                    @if($user && $user->isAdmin())
                    @php $newInquiriesCount = \App\Models\Inquiry::where('status', 'new')->count(); @endphp
                    <li>
                        <a href="{{ route('invest.admin.home', ['locale' => $locale]) }}"
                           class="inv-sidebar__nav-item {{ str_starts_with($currentRoute, 'invest.admin') ? 'inv-sidebar__nav-item--active' : '' }}">
                            @include('invest.partials.icon', ['name' => 'gear'])
                            {{ __('invest.nav.admin') }}
                            @if($newInquiriesCount > 0)
                            <span class="inv-nav-badge">{{ $newInquiriesCount }}</span>
                            @endif
                        </a>
                    </li>
                    @endif
                </ul>
            </nav>

            <div class="inv-sidebar__footer">
                <div class="inv-sidebar__lang">
                    @php
                        $routeParams = request()->route()->parameters();
                        $langParamsMK = array_merge($routeParams, ['locale' => 'mk']);
                        $langParamsEN = array_merge($routeParams, ['locale' => 'en']);
                    @endphp
                    <a href="{{ route($currentRoute, $langParamsMK) }}"
                       class="inv-lang-link {{ $locale === 'mk' ? 'inv-lang-link--active' : '' }}">МК</a>
                    <span style="color:rgba(246,241,231,0.2)">|</span>
                    <a href="{{ route($currentRoute, $langParamsEN) }}"
                       class="inv-lang-link {{ $locale === 'en' ? 'inv-lang-link--active' : '' }}">EN</a>
                </div>
                @if($user)
                <span class="inv-sidebar__user-name">{{ $user->name }}</span>
                @endif
                <form method="POST" action="{{ route('invest.logout', ['locale' => $locale]) }}">
                    @csrf
                    <button type="submit" class="inv-sidebar__logout-btn">{{ __('invest.nav.logout') }}</button>
                </form>
            </div>
        </aside>

        {{-- Main content --}}
        <main id="main" class="inv-main">
            @yield('invest_content')
        </main>
    </div>

    {{-- Mobile bottom nav --}}
    <nav class="inv-bottomnav" aria-label="{{ __('invest.nav.bottom') }}">
        @foreach($navItems as $item)
        <a href="{{ route($item['route'], ['locale' => $locale]) }}"
           class="inv-bottomnav__item {{ $currentRoute === $item['route'] ? 'inv-bottomnav__item--active' : '' }}"
           {{ $currentRoute === $item['route'] ? 'aria-current=page' : '' }}>
            @include('invest.partials.icon', ['name' => $item['icon']])
            <span>{{ $item['label'] }}</span>
        </a>
        @endforeach
    </nav>

    @stack('invest_scripts')
</body>
</html>
