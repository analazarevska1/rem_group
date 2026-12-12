@extends('layouts.invest')
@section('title', __('invest.profile.title'))

@section('invest_content')
<div class="inv-page">
    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.profile.title') }}</h1>
    </div>

    {{-- Profile info form --}}
    <div class="inv-card">
        <h2 class="inv-section-title">{{ __('invest.profile.title') }}</h2>

        @if(session('success'))
        <div class="inv-flash inv-flash--ok" role="alert">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('invest.profile.update', ['locale' => app()->getLocale()]) }}" novalidate>
            @csrf

            <div class="inv-form-row">
                <div style="flex:1;">
                    <label for="name" class="inv-label">{{ __('invest.profile.name') }}</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="inv-input {{ $errors->has('name') ? 'inv-input--error' : '' }}"
                        value="{{ old('name', $user->name) }}"
                        autocomplete="name"
                    >
                    @error('name')<span class="inv-field-error">{{ $message }}</span>@enderror
                </div>
                <div style="flex:1;">
                    <label class="inv-label">{{ __('invest.profile.email') }}</label>
                    <input type="email" class="inv-input" value="{{ $user->email }}" disabled readonly>
                    <span style="font-size:0.75rem;color:var(--inv-neutral-500);">E-поштата не може да се смени.</span>
                </div>
            </div>

            <div style="margin-top:var(--inv-space-lg);">
                <label class="inv-label" style="display:flex;align-items:flex-start;gap:var(--inv-space-sm);cursor:pointer;">
                    <input
                        type="checkbox"
                        name="is_visible"
                        value="1"
                        {{ $user->is_visible ? 'checked' : '' }}
                        style="margin-top:2px;flex-shrink:0;"
                    >
                    <span>
                        <strong>{{ __('invest.profile.visible_label') }}</strong><br>
                        <span style="font-size:0.8125rem;color:var(--inv-neutral-500);">{{ __('invest.profile.visibility_note') }}</span>
                    </span>
                </label>
            </div>

            <div style="margin-top:var(--inv-space-xl);">
                <button type="submit" class="inv-btn inv-btn--primary">{{ __('invest.profile.save') }}</button>
            </div>
        </form>
    </div>

    {{-- Change password --}}
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <h2 class="inv-section-title">{{ __('invest.profile.change_password') }}</h2>

        @if(session('password_success'))
        <div class="inv-flash inv-flash--ok" role="alert">{{ session('password_success') }}</div>
        @endif

        <form method="POST" action="{{ route('invest.profile.password', ['locale' => app()->getLocale()]) }}" novalidate>
            @csrf

            <div class="inv-form-row">
                <div style="flex:1;">
                    <label for="current_password" class="inv-label">{{ __('invest.profile.current_password') }}</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        class="inv-input {{ $errors->has('current_password') ? 'inv-input--error' : '' }}"
                        autocomplete="current-password"
                    >
                    @error('current_password')<span class="inv-field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="inv-form-row" style="margin-top:var(--inv-space-md);">
                <div style="flex:1;">
                    <label for="password" class="inv-label">{{ __('invest.profile.new_password') }}</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="inv-input {{ $errors->has('password') ? 'inv-input--error' : '' }}"
                        autocomplete="new-password"
                    >
                    @error('password')<span class="inv-field-error">{{ $message }}</span>@enderror
                </div>
                <div style="flex:1;">
                    <label for="password_confirmation" class="inv-label">{{ __('invest.profile.confirm_password') }}</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="inv-input"
                        autocomplete="new-password"
                    >
                </div>
            </div>

            <div style="margin-top:var(--inv-space-xl);">
                <button type="submit" class="inv-btn inv-btn--primary">{{ __('invest.profile.change_password') }}</button>
            </div>
        </form>
    </div>

</div>
@endsection
