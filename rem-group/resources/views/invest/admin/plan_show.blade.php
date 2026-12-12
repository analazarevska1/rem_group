@extends('layouts.invest')
@section('title', __('invest.admin.plan_detail'))

@section('invest_content')
@php $locale = app()->getLocale(); @endphp
<div class="inv-page">
    <nav class="inv-breadcrumb" aria-label="breadcrumb">
        <a href="{{ route('invest.admin.plans', ['locale' => $locale]) }}" class="inv-breadcrumb__link">{{ __('invest.admin.plans_title') }}</a>
        <span class="inv-breadcrumb__sep" aria-hidden="true">›</span>
        <span class="inv-breadcrumb__current">Plan #{{ $plan->id }}</span>
    </nav>

    <div class="inv-page-header" style="margin-top:var(--inv-space-lg);">
        <h1 class="inv-page-title">{{ __('invest.admin.plan_detail') }} #{{ $plan->id }}</h1>
        <span class="inv-badge inv-badge--{{ $plan->status }}">{{ __('invest.plan.' . $plan->status) }}</span>
    </div>

    @if(session('success'))
    <div class="inv-flash inv-flash--ok" role="alert">{{ session('success') }}</div>
    @endif

    {{-- User info + capital --}}
    <div class="inv-card">
        <div class="inv-figures-grid">
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.admin.investor') }}</span>
                <span class="inv-figure-block__value" style="font-size:1.1rem;">{{ $plan->user?->name }}</span>
                <span style="font-size:0.8125rem;color:var(--inv-neutral-500);">{{ $plan->user?->email }}</span>
            </div>
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.plan.total_capital') }}</span>
                <span class="inv-figure-block__value">{{ number_format($plan->total_capital, 0, ',', '.') }} EUR</span>
            </div>
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.admin.confirmed_date') }}</span>
                <span class="inv-figure-block__value" style="font-size:1rem;">{{ $plan->confirmed_at?->format('d.m.Y H:i') ?? '—' }}</span>
            </div>
        </div>

        @if($plan->admin_note)
        <div style="margin-top:var(--inv-space-lg);padding:var(--inv-space-md);background:var(--inv-neutral-100);border-left:3px solid var(--inv-champagne);border-radius:var(--inv-radius);">
            <span style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--inv-neutral-500);">{{ __('invest.admin.admin_note') }}</span>
            <p style="margin:0.25rem 0 0;font-size:0.9rem;">{{ $plan->admin_note }}</p>
        </div>
        @endif
    </div>

    {{-- Allocations table --}}
    <div class="inv-card" style="margin-top:var(--inv-space-lg);">
        <h2 class="inv-section-title">{{ __('invest.plan.allocations') }}</h2>
        <table class="inv-admin-table">
            <thead>
                <tr>
                    <th>{{ __('invest.plan.category') }}</th>
                    <th class="text-right">{{ __('invest.plan.percent') }}</th>
                    <th class="text-right">{{ __('invest.plan.eur_amount') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plan->planAllocations as $alloc)
                <tr>
                    <td>{{ $locale === 'mk' ? $alloc->category->name_mk : $alloc->category->name_en }}</td>
                    <td class="text-right">{{ number_format($alloc->percent, 2) }}%</td>
                    <td class="text-right">{{ number_format($plan->total_capital * $alloc->percent / 100, 0, ',', '.') }} EUR</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Review form (only for confirmed plans) --}}
    @if($plan->status === 'confirmed')
    <div class="inv-card" style="margin-top:var(--inv-space-lg);">
        <h2 class="inv-section-title">{{ __('invest.admin.mark_reviewed') }}</h2>
        <form method="POST" action="{{ route('invest.admin.plans.review', ['locale' => $locale, 'plan' => $plan->id]) }}" novalidate>
            @csrf @method('PATCH')
            <div>
                <label for="admin_note" class="inv-label">{{ __('invest.admin.review_note') }}</label>
                <textarea
                    id="admin_note"
                    name="admin_note"
                    class="inv-input"
                    rows="4"
                    style="width:100%;resize:vertical;"
                    placeholder="{{ __('invest.admin.review_note') }}"></textarea>
            </div>
            <div style="margin-top:var(--inv-space-lg);">
                <button type="submit" class="inv-btn inv-btn--primary">{{ __('invest.admin.mark_reviewed') }}</button>
            </div>
        </form>
    </div>
    @endif

</div>
@endsection
