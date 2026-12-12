@extends('layouts.invest')
@section('title', __('invest.projects.title'))

@section('invest_content')
@php $locale = app()->getLocale(); @endphp

<div class="inv-page">
    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.projects.title') }}</h1>
    </div>

    {{-- Tabs --}}
    <div class="inv-tabs" role="tablist">
        <a href="{{ route('invest.projects', ['locale' => $locale, 'tab' => 'active', 'search' => $search, 'category' => $categoryFilter]) }}"
           class="inv-tab {{ $tab === 'active' ? 'inv-tab--active' : '' }}"
           role="tab" aria-selected="{{ $tab === 'active' ? 'true' : 'false' }}">
            {{ __('invest.projects.active') }}
        </a>
        <a href="{{ route('invest.projects', ['locale' => $locale, 'tab' => 'completed', 'search' => $search, 'category' => $categoryFilter]) }}"
           class="inv-tab {{ $tab === 'completed' ? 'inv-tab--active' : '' }}"
           role="tab" aria-selected="{{ $tab === 'completed' ? 'true' : 'false' }}">
            {{ __('invest.projects.completed') }}
        </a>
    </div>

    {{-- Search + filter --}}
    <form method="GET" action="{{ route('invest.projects', ['locale' => $locale]) }}" class="inv-search-row">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input
            type="search"
            name="search"
            class="inv-input"
            placeholder="{{ __('invest.projects.search') }}"
            value="{{ $search }}"
            style="flex:1;min-width:0;"
        >
        <select name="category" class="inv-input" style="max-width:220px;">
            <option value="">{{ __('invest.projects.filter_all') }}</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ $categoryFilter == $cat->id ? 'selected' : '' }}>
                {{ $locale === 'mk' ? $cat->name_mk : $cat->name_en }}
            </option>
            @endforeach
        </select>
        <button type="submit" class="inv-btn inv-btn--ghost">{{ __('invest.projects.search') }}</button>
    </form>

    {{-- Cards grid --}}
    @if($projects->isEmpty())
    <div class="inv-empty-state">
        <p>{{ __('invest.projects.no_projects') }}</p>
    </div>
    @else
    <div class="inv-project-grid">
        @foreach($projects as $project)
        @php
            $title   = $locale === 'mk' ? $project->title_mk : $project->title_en;
            $catName = $locale === 'mk' ? $project->category->name_mk : $project->category->name_en;
        @endphp
        <article class="inv-project-card">
            <div class="inv-project-card__img" aria-hidden="true">
                @if($project->image_path)
                <img src="{{ asset($project->image_path) }}" alt="{{ $title }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                <span style="display:flex;align-items:center;justify-content:center;height:100%;color:var(--inv-neutral-500);font-size:0.8125rem;padding:0.5rem;text-align:center;">{{ $title }}</span>
                @endif
            </div>
            <div class="inv-project-card__body">
                <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;flex-wrap:wrap;">
                    <span class="inv-badge inv-badge--{{ $project->status }}">{{ __('invest.projects.' . $project->status) }}</span>
                    <span style="font-size:0.75rem;color:var(--inv-neutral-500);">{{ $catName }}</span>
                </div>
                <h3 class="inv-project-card__title">{{ $title }}</h3>
                <p class="inv-project-card__meta">
                    <svg width="10" height="13" viewBox="0 0 10 13" fill="none" aria-hidden="true" style="vertical-align:middle;margin-right:3px;"><path d="M5 0C2.24 0 0 2.24 0 5c0 3.75 5 8 5 8s5-4.25 5-8c0-2.76-2.24-5-5-5zm0 6.5a1.5 1.5 0 110-3 1.5 1.5 0 010 3z" fill="currentColor"/></svg>
                    {{ $project->location }}
                </p>

                <div class="inv-project-card__figures">
                    <div class="inv-figure-row">
                        <span class="inv-figure-row__label">{{ __('invest.projects.invested') }}</span>
                        <span class="inv-figure-row__value">{{ number_format($project->invested_amount, 0, ',', '.') }} EUR <span class="inv-demo-badge" style="font-size:0.6rem;">Demo</span></span>
                    </div>
                    <div class="inv-figure-row">
                        <span class="inv-figure-row__label">{{ __('invest.projects.target_value') }}</span>
                        <span class="inv-figure-row__value">{{ number_format($project->target_value, 0, ',', '.') }} EUR <span class="inv-figure-label">{{ __('invest.general.target') }}</span></span>
                    </div>
                    <div class="inv-figure-row">
                        <span class="inv-figure-row__label">{{ __('invest.projects.target_return') }}</span>
                        <span class="inv-figure-row__value">{{ number_format($project->target_return_percent, 2) }}% <span class="inv-figure-label">{{ __('invest.general.target') }}</span></span>
                    </div>
                </div>

                <div class="inv-progress-bar" style="margin:0.75rem 0 0.25rem;" role="progressbar" aria-valuenow="{{ $project->progress_percent }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="inv-progress-bar__fill" style="width:{{ $project->progress_percent }}%;"></div>
                </div>
                <span style="font-size:0.75rem;color:var(--inv-neutral-500);">{{ number_format($project->progress_percent, 0) }}% {{ __('invest.projects.progress') }}</span>

                <div style="margin-top:var(--inv-space-md);">
                    <a href="{{ route('invest.projects.show', ['locale' => $locale, 'project' => $project->id]) }}" class="inv-btn inv-btn--ghost" style="font-size:0.8125rem;">
                        {{ __('invest.projects.detail') }} →
                    </a>
                </div>
            </div>
        </article>
        @endforeach
    </div>
    @endif

</div>
@endsection
