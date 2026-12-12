@extends('layouts.invest')
@section('title', __('invest.admin.inquiry_detail'))

@section('invest_content')
@php $locale = app()->getLocale(); @endphp
<div class="inv-page">
    <nav class="inv-breadcrumb" aria-label="breadcrumb">
        <a href="{{ route('invest.admin.inquiries', ['locale' => $locale]) }}" class="inv-breadcrumb__link">{{ __('invest.admin.inquiries_title') }}</a>
        <span class="inv-breadcrumb__sep" aria-hidden="true">›</span>
        <span class="inv-breadcrumb__current">#{{ $inquiry->id }}</span>
    </nav>

    <div class="inv-page-header" style="margin-top:var(--inv-space-lg);">
        <h1 class="inv-page-title">{{ __('invest.admin.inquiry_detail') }} #{{ $inquiry->id }}</h1>
        <span class="inv-badge {{ $inquiry->statusBadgeClass() }}">{{ __('invest.admin.inq_status_' . $inquiry->status) }}</span>
    </div>

    @if(session('success'))
    <div class="inv-flash inv-flash--ok" role="alert">{{ session('success') }}</div>
    @endif

    {{-- Contact info --}}
    <div class="inv-card">
        <div class="inv-figures-grid">
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.admin.name') }}</span>
                <span class="inv-figure-block__value" style="font-size:1.1rem;">{{ $inquiry->name }}</span>
                <span style="font-size:0.8125rem;color:var(--inv-neutral-500);">{{ $inquiry->email }}</span>
                @if($inquiry->phone)
                <span style="font-size:0.8125rem;color:var(--inv-neutral-500);">{{ $inquiry->phone }}</span>
                @endif
            </div>
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.admin.service') }}</span>
                <span class="inv-figure-block__value" style="font-size:1rem;">{{ $inquiry->service }}</span>
            </div>
            <div class="inv-figure-block">
                <span class="inv-figure-block__label">{{ __('invest.admin.date') }}</span>
                <span class="inv-figure-block__value" style="font-size:1rem;">{{ $inquiry->created_at->format('d.m.Y H:i') }}</span>
            </div>
        </div>

        @if($inquiry->property)
        <div style="margin-top:var(--inv-space-lg);padding:var(--inv-space-md);background:var(--inv-neutral-100);border-left:3px solid var(--inv-champagne);border-radius:var(--inv-radius);">
            <span style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--inv-neutral-500);">{{ __('invest.admin.property_ref') }}</span>
            <p style="margin:0.25rem 0 0;font-size:0.9rem;">{{ $inquiry->property }}</p>
        </div>
        @endif
    </div>

    {{-- Full message --}}
    <div class="inv-card" style="margin-top:var(--inv-space-lg);">
        <h2 class="inv-section-title">{{ __('invest.admin.message') }}</h2>
        <p style="white-space:pre-wrap;font-size:0.9375rem;line-height:1.65;">{{ $inquiry->message }}</p>
    </div>

    {{-- Update status + notes --}}
    <div class="inv-card" style="margin-top:var(--inv-space-lg);">
        <h2 class="inv-section-title">{{ __('invest.admin.update_status') }}</h2>
        <form method="POST" action="{{ route('invest.admin.inquiries.update', ['locale' => $locale, 'inquiry' => $inquiry->id]) }}" novalidate>
            @csrf @method('PATCH')
            <div class="inv-form-row">
                <div>
                    <label class="inv-label">{{ __('invest.admin.status') }}</label>
                    <select name="status" class="inv-input">
                        <option value="new"       {{ $inquiry->status === 'new'       ? 'selected' : '' }}>{{ __('invest.admin.inq_status_new') }}</option>
                        <option value="contacted" {{ $inquiry->status === 'contacted' ? 'selected' : '' }}>{{ __('invest.admin.inq_status_contacted') }}</option>
                        <option value="closed"    {{ $inquiry->status === 'closed'    ? 'selected' : '' }}>{{ __('invest.admin.inq_status_closed') }}</option>
                    </select>
                </div>
            </div>
            <div style="margin-top:var(--inv-space-md);">
                <label class="inv-label">{{ __('invest.admin.internal_notes') }}</label>
                <textarea name="notes" class="inv-input" rows="5"
                          style="width:100%;resize:vertical;">{{ old('notes', $inquiry->notes) }}</textarea>
            </div>
            <div style="margin-top:var(--inv-space-lg);">
                <button type="submit" class="inv-btn inv-btn--primary">{{ __('invest.admin.update_status') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
