@extends('layouts.invest')
@php
    $locale = app()->getLocale();
    $title  = $locale === 'mk' ? $project->title_mk : $project->title_en;
    $desc   = $locale === 'mk' ? $project->description_mk : $project->description_en;
    $catName = $locale === 'mk' ? $project->category->name_mk : $project->category->name_en;
@endphp
@section('title', $title)

@section('invest_content')
<div class="inv-page">

    {{-- Breadcrumb --}}
    <nav class="inv-breadcrumb" aria-label="breadcrumb">
        <a href="{{ route('invest.projects', ['locale' => $locale]) }}" class="inv-breadcrumb__link">{{ __('invest.projects.title') }}</a>
        <span class="inv-breadcrumb__sep" aria-hidden="true">›</span>
        <span class="inv-breadcrumb__current">{{ $title }}</span>
    </nav>

    <div class="inv-page-header" style="margin-top:var(--inv-space-lg);">
        <h1 class="inv-page-title">{{ $title }}</h1>
        <div style="display:flex;align-items:center;gap:var(--inv-space-sm);flex-wrap:wrap;">
            <span class="inv-badge inv-badge--{{ $project->status }}">{{ __('invest.projects.' . $project->status) }}</span>
            <span class="inv-demo-badge">{{ __('invest.general.demo_badge') }}</span>
        </div>
    </div>

    {{-- Image --}}
    <div class="inv-project-hero">
        @if($project->image_path)
        <img src="{{ asset($project->image_path) }}" alt="{{ $title }}" style="width:100%;height:280px;object-fit:cover;border-radius:var(--inv-radius-md);">
        @else
        <div style="width:100%;height:200px;background:var(--inv-neutral-200);border-radius:var(--inv-radius-md);display:flex;align-items:center;justify-content:center;">
            <span style="color:var(--inv-neutral-500);font-size:0.875rem;">{{ $title }}</span>
        </div>
        @endif
    </div>

    {{-- Meta --}}
    <div class="inv-card" style="margin-top:var(--inv-space-lg);">
        <div style="display:flex;gap:var(--inv-space-xl);flex-wrap:wrap;margin-bottom:var(--inv-space-lg);">
            <div>
                <span style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--inv-neutral-500);">{{ __('invest.projects.category') }}</span><br>
                <span style="font-weight:500;">{{ $catName }}</span>
            </div>
            <div>
                <span style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--inv-neutral-500);">{{ __('invest.projects.location') }}</span><br>
                <span style="font-weight:500;">{{ $project->location }}</span>
            </div>
        </div>

        <div class="inv-figures-grid">
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.projects.invested') }} <span class="inv-demo-badge" style="font-size:0.6rem;">Demo</span></span>
                <span class="inv-figure-block__value">{{ number_format($project->invested_amount, 0, ',', '.') }} EUR</span>
            </div>
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.projects.target_value') }} <span class="inv-figure-label">{{ __('invest.general.target') }}</span></span>
                <span class="inv-figure-block__value">{{ number_format($project->target_value, 0, ',', '.') }} EUR</span>
            </div>
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.projects.target_return') }} <span class="inv-figure-label">{{ __('invest.general.target') }}</span></span>
                <span class="inv-figure-block__value">{{ number_format($project->target_return_percent, 2) }}%</span>
            </div>
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.projects.progress') }}</span>
                <span class="inv-figure-block__value">{{ number_format($project->progress_percent, 0) }}%</span>
            </div>
        </div>

        <div class="inv-progress-bar" style="margin-top:var(--inv-space-md);" role="progressbar" aria-valuenow="{{ $project->progress_percent }}" aria-valuemin="0" aria-valuemax="100">
            <div class="inv-progress-bar__fill" style="width:{{ $project->progress_percent }}%;"></div>
        </div>
    </div>

    {{-- Description --}}
    <div class="inv-card" style="margin-top:var(--inv-space-lg);">
        <p style="line-height:1.75;color:var(--inv-neutral-700);">{{ $desc }}</p>
        <p class="inv-plan-note" style="margin-top:var(--inv-space-lg);">{{ __('invest.projects.demo_note') }}</p>
    </div>

    {{-- Updates timeline --}}
    @if($updates->count())
    <div class="inv-card" style="margin-top:var(--inv-space-lg);">
        <h2 class="inv-section-title">{{ __('invest.projects.updates') }}</h2>
        <ul class="inv-activity-list">
            @foreach($updates as $update)
            <li class="inv-activity-item">
                <span class="inv-activity-date">{{ $update->date->format('d.m.Y') }}</span>
                <span class="inv-activity-text">{{ $locale === 'mk' ? $update->text_mk : $update->text_en }}</span>
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    <div style="margin-top:var(--inv-space-xl);">
        <a href="{{ route('invest.projects', ['locale' => $locale]) }}" class="inv-btn inv-btn--ghost">← {{ __('invest.projects.back') }}</a>
    </div>

</div>
@endsection
