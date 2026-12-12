@extends('layouts.invest')
@section('title', __('invest.admin.users_title'))

@section('invest_content')
@php $locale = app()->getLocale(); @endphp
<div class="inv-page inv-page--wide">
    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.admin.users_title') }}</h1>
    </div>

    @if(session('success'))
    <div class="inv-flash inv-flash--ok" role="alert">{{ session('success') }}</div>
    @endif

    {{-- Create user form --}}
    <div class="inv-card">
        <h2 class="inv-section-title">{{ __('invest.admin.create_user') }}</h2>
        <form method="POST" action="{{ route('invest.admin.users.store', ['locale' => $locale]) }}" novalidate>
            @csrf
            <div class="inv-form-row">
                <div style="flex:1;">
                    <label for="name" class="inv-label">{{ __('invest.profile.name') }}</label>
                    <input type="text" id="name" name="name" class="inv-input {{ $errors->has('name') ? 'inv-input--error' : '' }}" value="{{ old('name') }}" required>
                    @error('name')<span class="inv-field-error">{{ $message }}</span>@enderror
                </div>
                <div style="flex:1;">
                    <label for="email" class="inv-label">{{ __('invest.profile.email') }}</label>
                    <input type="email" id="email" name="email" class="inv-input {{ $errors->has('email') ? 'inv-input--error' : '' }}" value="{{ old('email') }}" required>
                    @error('email')<span class="inv-field-error">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="inv-form-row" style="margin-top:var(--inv-space-md);">
                <div style="flex:1;">
                    <label for="password" class="inv-label">{{ __('invest.auth.password') }}</label>
                    <input type="password" id="password" name="password" class="inv-input {{ $errors->has('password') ? 'inv-input--error' : '' }}" required>
                    @error('password')<span class="inv-field-error">{{ $message }}</span>@enderror
                </div>
                <div style="flex:1;">
                    <label for="role" class="inv-label">{{ __('invest.admin.role') }}</label>
                    <select id="role" name="role" class="inv-input">
                        <option value="investor" {{ old('role') === 'investor' ? 'selected' : '' }}>{{ __('invest.admin.role_investor') }}</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>{{ __('invest.admin.role_admin') }}</option>
                    </select>
                </div>
            </div>
            <div style="margin-top:var(--inv-space-lg);">
                <button type="submit" class="inv-btn inv-btn--primary">{{ __('invest.admin.create_user') }}</button>
            </div>
        </form>
    </div>

    {{-- Users table --}}
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <div style="overflow-x:auto;">
            <table class="inv-admin-table">
                <thead>
                    <tr>
                        <th>{{ __('invest.profile.name') }}</th>
                        <th>{{ __('invest.profile.email') }}</th>
                        <th>{{ __('invest.admin.role') }}</th>
                        <th>{{ __('invest.profile.visibility') }}</th>
                        <th>{{ __('invest.admin.created') }}</th>
                        <th>{{ __('invest.admin.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="inv-badge {{ $u->isAdmin() ? 'inv-badge--completed' : 'inv-badge--active' }}">{{ __('invest.admin.' . ($u->isAdmin() ? 'role_admin' : 'role_investor')) }}</span></td>
                        <td>{{ $u->is_visible ? '✓' : '—' }}</td>
                        <td style="white-space:nowrap;">{{ $u->created_at->format('d.m.Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('invest.admin.users.update', ['locale' => $locale, 'user' => $u->id]) }}" style="display:inline;">
                                @csrf @method('PATCH')
                                <input type="hidden" name="action" value="reset_password">
                                <button type="submit" class="inv-btn inv-btn--ghost" style="font-size:0.75rem;padding:2px 8px;">{{ __('invest.admin.reset_pass') }}</button>
                            </form>
                            <form method="POST" action="{{ route('invest.admin.users.update', ['locale' => $locale, 'user' => $u->id]) }}" style="display:inline;margin-left:4px;">
                                @csrf @method('PATCH')
                                <input type="hidden" name="action" value="toggle_visible">
                                <button type="submit" class="inv-btn inv-btn--ghost" style="font-size:0.75rem;padding:2px 8px;">{{ __('invest.admin.toggle_visible') }}</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
