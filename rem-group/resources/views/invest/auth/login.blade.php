@extends('layouts.invest_guest')

@section('title', __('invest.auth.login_title'))

@section('guest_content')
<div>
    {{-- Wordmark --}}
    <div style="text-align:center; margin-bottom:2.5rem;">
        <div style="font-family: var(--inv-font-serif); font-size:2rem; font-weight:600; letter-spacing:0.03em; color:var(--inv-ivory); line-height:1;">
            REM <span style="color:var(--inv-champagne);">Invest</span>
        </div>
        <div style="font-size:0.75rem; letter-spacing:0.14em; text-transform:uppercase; color:rgba(246,241,231,0.5); margin-top:0.5rem;">
            {{ __('invest.auth.portal_subtitle') }}
        </div>
    </div>

    {{-- Card --}}
    <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(201,180,138,0.2); border-radius:4px; padding:2rem;">

        {{-- Error --}}
        @if($errors->any())
        <div class="inv-alert inv-alert--error" style="margin-bottom:1.5rem;">
            {{ $errors->first() }}
        </div>
        @endif

        @if(session('status'))
        <div class="inv-alert inv-alert--success" style="margin-bottom:1.5rem;">
            {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="{{ route('invest.login.post', ['locale' => app()->getLocale()]) }}" novalidate>
            @csrf

            <div class="inv-form-group">
                <label for="email" class="inv-label">{{ __('invest.auth.email') }}</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="inv-input {{ $errors->has('email') ? 'inv-input--error' : '' }}"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    autofocus
                    required
                >
            </div>

            <div class="inv-form-group">
                <label for="password" class="inv-label">{{ __('invest.auth.password') }}</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="inv-input {{ $errors->has('password') ? 'inv-input--error' : '' }}"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div style="margin-bottom:1.5rem;">
                <label class="inv-checkbox-row">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    {{ __('invest.auth.remember') }}
                </label>
            </div>

            <button type="submit" class="inv-btn inv-btn--primary inv-btn--full">
                {{ __('invest.auth.sign_in') }}
            </button>
        </form>
    </div>

    {{-- Footer links --}}
    <div style="text-align:center; margin-top:1.5rem; display:flex; justify-content:space-between; font-size:0.8125rem; color:rgba(246,241,231,0.4);">
        <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" style="color:rgba(246,241,231,0.4); text-decoration:none;">
            ← {{ __('invest.auth.back_to_site') }}
        </a>
        <div>
            @php $locale = app()->getLocale(); $other = $locale === 'mk' ? 'en' : 'mk'; @endphp
            <a href="{{ route('invest.login', ['locale' => $locale]) }}"
               style="color: {{ $locale === 'mk' ? 'var(--inv-champagne)' : 'rgba(246,241,231,0.4)' }}; text-decoration:none; margin-right:0.5rem;">МК</a>
            <a href="{{ route('invest.login', ['locale' => $other]) }}"
               style="color: {{ $locale === 'en' ? 'var(--inv-champagne)' : 'rgba(246,241,231,0.4)' }}; text-decoration:none;">EN</a>
        </div>
    </div>
</div>
@endsection
