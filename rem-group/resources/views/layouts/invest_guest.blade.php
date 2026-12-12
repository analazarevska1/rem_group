<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('invest.auth.login_title')) — REM Invest</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/invest/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/invest/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/invest/layout.css') }}">
    @stack('styles')
</head>
<body class="invest-guest">
    <a class="inv-skip-link" href="#main">{{ __('invest.nav.skip') }}</a>

    <main id="main" style="display:flex; align-items:center; justify-content:center; min-height:100vh; padding: 2rem 1rem;">
        <div style="width:100%; max-width:400px;">
            @yield('guest_content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
