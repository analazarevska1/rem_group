<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('site.meta.title'))</title>
    <meta name="description" content="{{ __('site.meta.description') }}">
    <meta name="theme-color" content="#2F211B">
    @foreach ($locales as $code => $info)
    <link rel="alternate" hreflang="{{ $code }}" href="{{ route($routeName, ['locale' => $code]) }}">
    @endforeach

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/building.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
    @stack('styles')

    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="page-{{ $routeName }}">
    <a class="skip-link" href="#main">{{ __('site.nav.skip') }}</a>

    @include('partials.nav')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    <script type="module" src="{{ asset('js/app.js') }}"></script>
</body>
</html>
