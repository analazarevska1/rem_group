@extends('layouts.invest')
@section('title', __('invest.plan.confirmed_title'))

@section('invest_content')
<div class="inv-page">
    <div class="inv-card" style="text-align:center; padding:var(--inv-space-3xl) var(--inv-space-xl);">
        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin:0 auto var(--inv-space-lg); display:block;" aria-hidden="true">
            <circle cx="24" cy="24" r="23" stroke="var(--inv-emerald)" stroke-width="1.5"/>
            <path d="M15 24.5l6.5 6.5 11.5-13" stroke="var(--inv-emerald)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <h1 style="font-family:var(--inv-font-serif); font-size:1.75rem; color:var(--inv-navy); margin-bottom:var(--inv-space-md);">
            {{ __('invest.plan.confirmed_title') }}
        </h1>
        <p style="color:var(--inv-neutral-500); max-width:400px; margin:0 auto var(--inv-space-xl); line-height:1.7;">
            {{ __('invest.plan.confirmed_message') }}
        </p>
        @if($plan)
        <div style="display:inline-block; background:var(--inv-neutral-100); border:1px solid var(--inv-neutral-200); border-radius:var(--inv-radius-md); padding:var(--inv-space-md) var(--inv-space-xl); margin-bottom:var(--inv-space-xl);">
            <span style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; color:var(--inv-neutral-500);">{{ __('invest.plan.total_capital') }}</span><br>
            <span style="font-family:var(--inv-font-serif); font-size:2rem; font-weight:600; color:var(--inv-navy); font-variant-numeric:tabular-nums;">
                {{ number_format($plan->total_capital, 0, ',', '.') }} EUR
            </span>
        </div>
        @endif
        <div>
            <a href="{{ route('invest.home', ['locale' => app()->getLocale()]) }}" class="inv-btn inv-btn--primary">
                {{ __('invest.nav.home') }}
            </a>
        </div>
    </div>
</div>
@endsection
