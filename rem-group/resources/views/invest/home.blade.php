@extends('layouts.invest')
@section('title', __('invest.nav.home'))

@section('invest_content')
@php
    $locale  = app()->getLocale();
    $catColors = ['#C9B48A','#2F7D5B','#1E3A5F','#8A8678','#DDD0AE','#3A9B70'];
@endphp

<div class="inv-page">

    {{-- Welcome --}}
    <div class="inv-page-header">
        <h1 class="inv-page-title">
            {{ __('invest.home.welcome') }}, {{ $user->name }}
        </h1>
        <span class="inv-demo-badge">{{ __('invest.general.demo_badge') }}</span>
    </div>

    {{-- Draft notice --}}
    @if($draftPlan && !$plan)
    <div class="inv-flash inv-flash--ok" style="display:flex;align-items:center;justify-content:space-between;">
        <span>{{ __('invest.home.draft_exists') }}</span>
        <a href="{{ route('invest.investments', ['locale' => $locale]) }}" class="inv-btn inv-btn--ghost" style="font-size:0.8125rem;padding:0.25rem 0.75rem;">
            {{ __('invest.home.continue_draft') }}
        </a>
    </div>
    @endif

    {{-- Stats row --}}
    <div class="inv-stats-row">
        @if($plan)
        <div class="inv-stat-card">
            <span class="inv-stat-card__number">{{ number_format($plan->total_capital, 0, ',', '.') }}</span>
            <span class="inv-stat-card__label">{{ __('invest.home.total_capital') }} EUR</span>
            <span class="inv-badge inv-badge--{{ $plan->status }}" style="margin-top:0.5rem;align-self:flex-start;">{{ __('invest.plan.' . $plan->status) }}</span>
        </div>
        @else
        <div class="inv-cta-card">
            <p style="margin:0 0 var(--inv-space-md);color:var(--inv-neutral-500);font-size:0.9rem;">{{ __('invest.home.no_plan_cta') }}</p>
            <a href="{{ route('invest.investments', ['locale' => $locale]) }}" class="inv-btn inv-btn--primary">
                {{ __('invest.home.create_plan') }}
            </a>
        </div>
        @endif

        <div class="inv-stat-card">
            <span class="inv-stat-card__number">{{ $activeProjects }}</span>
            <span class="inv-stat-card__label">{{ __('invest.home.active_projects') }}</span>
        </div>

        <div class="inv-stat-card">
            <span class="inv-stat-card__number">{{ $completedProjects }}</span>
            <span class="inv-stat-card__label">{{ __('invest.home.completed_projects') }}</span>
        </div>
    </div>

    {{-- Allocation donut chart (only if confirmed plan) --}}
    @if($plan && $plan->planAllocations->count())
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <h2 class="inv-section-title">{{ __('invest.home.allocation_overview') }}</h2>

        @php
            $circumference = 2 * M_PI * 50; // ≈ 314.16
            $offset = 0;
            $slices = [];
            $i = 0;
            foreach ($plan->planAllocations as $alloc) {
                if ($alloc->percent > 0) {
                    $dash = $circumference * ($alloc->percent / 100);
                    $slices[] = [
                        'dash'     => $dash,
                        'offset'   => $circumference - $offset,
                        'color'    => $catColors[$i % count($catColors)],
                        'percent'  => $alloc->percent,
                        'name'     => $locale === 'mk' ? $alloc->category->name_mk : $alloc->category->name_en,
                    ];
                    $offset += $dash;
                    $i++;
                }
            }
        @endphp

        <div style="display:flex;align-items:center;gap:var(--inv-space-2xl);flex-wrap:wrap;">
            <svg width="140" height="140" viewBox="0 0 120 120" aria-hidden="true" style="flex-shrink:0;">
                <circle cx="60" cy="60" r="50" fill="none" stroke="var(--inv-neutral-200)" stroke-width="10"/>
                @foreach($slices as $slice)
                <circle
                    cx="60" cy="60" r="50"
                    fill="none"
                    stroke="{{ $slice['color'] }}"
                    stroke-width="10"
                    stroke-dasharray="{{ number_format($slice['dash'], 4, '.', '') }} {{ number_format($circumference, 4, '.', '') }}"
                    stroke-dashoffset="{{ number_format($slice['offset'], 4, '.', '') }}"
                    transform="rotate(-90 60 60)"
                    stroke-linecap="butt"
                />
                @endforeach
            </svg>

            <div class="inv-donut-legend">
                @foreach($slices as $slice)
                <div class="inv-legend-item">
                    <span class="inv-legend-dot" style="background:{{ $slice['color'] }};"></span>
                    <span class="inv-legend-name">{{ $slice['name'] }}</span>
                    <span class="inv-legend-pct">{{ number_format($slice['percent'], 1) }}%</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Recent activity --}}
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <h2 class="inv-section-title">{{ __('invest.home.recent_activity') }}</h2>

        @if($recentUpdates->isEmpty())
        <p style="color:var(--inv-neutral-500);font-size:0.875rem;">{{ __('invest.home.no_updates') }}</p>
        @else
        <ul class="inv-activity-list">
            @foreach($recentUpdates as $update)
            <li class="inv-activity-item">
                <span class="inv-activity-date">{{ $update->date->format('d.m.Y') }}</span>
                <span class="inv-activity-project">
                    <a href="{{ route('invest.projects.show', ['locale' => $locale, 'project' => $update->project_id]) }}" class="inv-link">
                        {{ $locale === 'mk' ? $update->project->title_mk : $update->project->title_en }}
                    </a>
                </span>
                <span class="inv-activity-text">{{ Str::limit($locale === 'mk' ? $update->text_mk : $update->text_en, 100) }}</span>
            </li>
            @endforeach
        </ul>
        @endif
    </div>

</div>
@endsection
