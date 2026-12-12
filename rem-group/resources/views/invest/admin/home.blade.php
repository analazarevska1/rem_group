@extends('layouts.invest')
@section('title', __('invest.admin.title'))

@section('invest_content')
@php $locale = app()->getLocale(); @endphp
<div class="inv-page">
    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.admin.title') }}</h1>
    </div>

    @if(session('success'))
    <div class="inv-flash inv-flash--ok" role="alert">{{ session('success') }}</div>
    @endif

    {{-- Stats --}}
    <div class="inv-stats-row">
        <a href="{{ route('invest.admin.users', ['locale' => $locale]) }}" class="inv-stat-card" style="text-decoration:none;">
            <span class="inv-stat-card__number">{{ $userCount }}</span>
            <span class="inv-stat-card__label">{{ __('invest.admin.users') }}</span>
        </a>
        <a href="{{ route('invest.admin.plans', ['locale' => $locale, 'status' => 'confirmed']) }}" class="inv-stat-card" style="text-decoration:none;">
            <span class="inv-stat-card__number">{{ $pendingPlans }}</span>
            <span class="inv-stat-card__label">{{ __('invest.admin.pending') }}</span>
        </a>
        <a href="{{ route('invest.admin.projects', ['locale' => $locale]) }}" class="inv-stat-card" style="text-decoration:none;">
            <span class="inv-stat-card__number">{{ $projectCount }}</span>
            <span class="inv-stat-card__label">{{ __('invest.nav.projects') }}</span>
        </a>
        <a href="{{ route('invest.admin.inquiries', ['locale' => $locale, 'status' => 'new']) }}" class="inv-stat-card" style="text-decoration:none;">
            <span class="inv-stat-card__number">{{ $newInquiries }}</span>
            <span class="inv-stat-card__label">{{ __('invest.admin.inquiries') }}</span>
        </a>
    </div>

    {{-- Quick links --}}
    <div style="display:flex;gap:var(--inv-space-md);flex-wrap:wrap;margin-top:var(--inv-space-xl);">
        <a href="{{ route('invest.admin.plans', ['locale' => $locale]) }}" class="inv-btn inv-btn--ghost">{{ __('invest.admin.plans') }}</a>
        <a href="{{ route('invest.admin.projects', ['locale' => $locale]) }}" class="inv-btn inv-btn--ghost">{{ __('invest.nav.projects') }}</a>
        <a href="{{ route('invest.admin.inquiries', ['locale' => $locale]) }}" class="inv-btn inv-btn--ghost">{{ __('invest.admin.inquiries') }}</a>
        <a href="{{ route('invest.admin.audit', ['locale' => $locale]) }}" class="inv-btn inv-btn--ghost">{{ __('invest.admin.audit_log') }}</a>
    </div>

    {{-- Recent audit --}}
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <h2 class="inv-section-title">{{ __('invest.admin.audit_log') }}</h2>
        @if($recentAuditLogs->isEmpty())
        <p style="color:var(--inv-neutral-500);font-size:0.875rem;">{{ __('invest.admin.no_logs') }}</p>
        @else
        <div style="overflow-x:auto;">
            <table class="inv-admin-table">
                <thead>
                    <tr>
                        <th>{{ __('invest.admin.date') }}</th>
                        <th>{{ __('invest.admin.action') }}</th>
                        <th>{{ __('invest.admin.subject') }}</th>
                        <th>{{ __('invest.admin.user') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAuditLogs as $log)
                    <tr>
                        <td style="white-space:nowrap;">{{ $log->created_at->format('d.m.Y H:i') }}</td>
                        <td><code style="font-size:0.8125rem;">{{ $log->action }}</code></td>
                        <td>{{ $log->subject_type }} #{{ $log->subject_id }}</td>
                        <td>{{ $log->user?->name ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
