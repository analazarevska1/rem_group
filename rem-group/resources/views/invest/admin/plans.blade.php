@extends('layouts.invest')
@section('title', __('invest.admin.plans_title'))

@section('invest_content')
@php $locale = app()->getLocale(); @endphp
<div class="inv-page inv-page--wide">
    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.admin.plans_title') }}</h1>
    </div>

    @if(session('success'))
    <div class="inv-flash inv-flash--ok" role="alert">{{ session('success') }}</div>
    @endif

    {{-- Status filter --}}
    <form method="GET" action="{{ route('invest.admin.plans', ['locale' => $locale]) }}" class="inv-search-row" style="margin-bottom:var(--inv-space-lg);">
        <select name="status" class="inv-input" style="max-width:200px;">
            <option value="">{{ __('invest.admin.all_statuses') }}</option>
            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>{{ __('invest.plan.draft') }}</option>
            <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>{{ __('invest.plan.confirmed') }}</option>
            <option value="reviewed" {{ $status === 'reviewed' ? 'selected' : '' }}>{{ __('invest.plan.reviewed') }}</option>
        </select>
        <button type="submit" class="inv-btn inv-btn--ghost">{{ __('invest.projects.search') }}</button>
    </form>

    <div class="inv-card">
        <div style="overflow-x:auto;">
            <table class="inv-admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('invest.admin.investor') }}</th>
                        <th class="text-right">{{ __('invest.home.total_capital') }} (EUR)</th>
                        <th>{{ __('invest.admin.status') }}</th>
                        <th>{{ __('invest.admin.confirmed_date') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $plan)
                    <tr>
                        <td>{{ $plan->id }}</td>
                        <td>{{ $plan->user?->name }}</td>
                        <td class="text-right">{{ number_format($plan->total_capital, 0, ',', '.') }}</td>
                        <td><span class="inv-badge inv-badge--{{ $plan->status }}">{{ __('invest.plan.' . $plan->status) }}</span></td>
                        <td style="white-space:nowrap;">{{ $plan->confirmed_at?->format('d.m.Y') ?? '—' }}</td>
                        <td>
                            <a href="{{ route('invest.admin.plans.show', ['locale' => $locale, 'plan' => $plan->id]) }}" class="inv-btn inv-btn--ghost" style="font-size:0.75rem;padding:2px 10px;">
                                {{ __('invest.projects.detail') }} →
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--inv-neutral-500);padding:2rem;">{{ __('invest.admin.no_plans') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
