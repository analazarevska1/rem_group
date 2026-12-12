@extends('layouts.invest')
@section('title', __('invest.plan.title'))

@section('invest_content')
<div class="inv-page">

    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.plan.title') }}</h1>
        <span class="inv-demo-badge">{{ __('invest.general.demo_badge') }}</span>
    </div>

    @if(session('success'))
    <div class="inv-flash inv-flash--ok" role="alert">{{ session('success') }}</div>
    @endif

    @if($errors->has('allocations'))
    <div class="inv-flash inv-flash--err" role="alert">{{ $errors->first('allocations') }}</div>
    @endif

    @if($plan && $plan->status !== 'draft')
    {{-- Confirmed / reviewed plan — read-only summary --}}
    <div class="inv-card inv-card--confirmed">
        <div class="inv-confirmed-header">
            <span class="inv-badge inv-badge--{{ $plan->status }}">{{ __('invest.plan.' . $plan->status) }}</span>
            <span class="inv-confirmed-date">{{ $plan->confirmed_at?->format('d.m.Y') }}</span>
        </div>
        <div class="inv-capital-display">
            <span class="inv-capital-label">{{ __('invest.plan.total_capital') }}</span>
            <span class="inv-capital-value">{{ number_format($plan->total_capital, 0, ',', '.') }} EUR</span>
        </div>

        <table class="inv-table inv-alloc-table" style="margin-top:1.5rem;">
            <thead>
                <tr>
                    <th>{{ __('invest.plan.category') }}</th>
                    <th class="text-right">{{ __('invest.plan.percent') }}</th>
                    <th class="text-right">{{ __('invest.plan.eur_amount') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plan->planAllocations as $alloc)
                @if($alloc->percent > 0)
                <tr>
                    <td>{{ app()->getLocale() === 'mk' ? $alloc->category->name_mk : $alloc->category->name_en }}</td>
                    <td class="text-right">{{ number_format($alloc->percent, 2) }} %</td>
                    <td class="text-right">{{ number_format($plan->total_capital * $alloc->percent / 100, 0, ',', '.') }} EUR</td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>

        <p class="inv-plan-note">{{ __('invest.plan.confirm_warning') }}</p>
    </div>

    @else
    {{-- Editable form (draft or no plan yet) --}}
    <form id="plan-form" method="POST" action="{{ route('invest.investments.store', ['locale' => app()->getLocale()]) }}" novalidate>
        @csrf

        {{-- Capital input --}}
        <div class="inv-card inv-capital-card">
            <label for="total_capital" class="inv-label inv-label--lg">{{ __('invest.plan.total_capital') }}</label>
            <div class="inv-capital-input-wrap">
                <span class="inv-currency-prefix">EUR</span>
                <input
                    type="number"
                    id="total_capital"
                    name="total_capital"
                    class="inv-input inv-capital-input {{ $errors->has('total_capital') ? 'inv-input--error' : '' }}"
                    value="{{ old('total_capital', $plan?->total_capital ?? '') }}"
                    min="1"
                    step="1000"
                    placeholder="0"
                    autocomplete="off"
                >
            </div>
            @error('total_capital')
            <span class="inv-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Category allocations --}}
        <div class="inv-card">
            <h2 class="inv-section-title">{{ __('invest.plan.allocations') }}</h2>

            <div class="alloc-rows">
                @foreach($categories as $cat)
                @php
                    $catName = app()->getLocale() === 'mk' ? $cat->name_mk : $cat->name_en;
                    $savedPct = $allocations[$cat->id] ?? 0;
                @endphp
                <div class="alloc-row" data-cat-id="{{ $cat->id }}">
                    <div class="alloc-row__label">
                        <span class="alloc-row__name">{{ $catName }}</span>
                        <span class="alloc-row__eur" id="eur-{{ $cat->id }}">—</span>
                    </div>
                    <div class="alloc-row__controls">
                        <input
                            type="range"
                            id="slider-{{ $cat->id }}"
                            class="alloc-slider"
                            min="0" max="100" step="0.5"
                            value="{{ $savedPct }}"
                            aria-label="{{ $catName }} {{ __('invest.plan.slider_label') }}"
                            tabindex="-1"
                        >
                        <div class="alloc-pct-wrap">
                            <input
                                type="number"
                                id="pct-{{ $cat->id }}"
                                name="allocations[{{ $cat->id }}]"
                                class="inv-input alloc-pct-input"
                                value="{{ $savedPct }}"
                                min="0" max="100" step="0.5"
                                aria-label="{{ $catName }} %"
                            >
                            <span class="alloc-pct-symbol">%</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Total indicator --}}
            <div class="alloc-total-row">
                <div class="alloc-bar">
                    <div class="alloc-bar__fill" id="alloc-bar" style="width:0%"></div>
                </div>
                <div class="alloc-total-info">
                    <span class="alloc-total-label">{{ __('invest.plan.total_indicator') }}</span>
                    <span class="alloc-total" id="alloc-total">0.00 %</span>
                    <span class="alloc-remain" id="alloc-remain"></span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="inv-plan-actions">
            <p class="inv-plan-warning">{{ __('invest.plan.confirm_warning') }}</p>
            <div class="inv-plan-buttons">
                <button type="submit" id="btn-draft" class="inv-btn inv-btn--ghost">
                    {{ __('invest.plan.save_draft') }}
                </button>
                <button
                    type="submit"
                    id="btn-confirm"
                    formaction="{{ route('invest.investments.confirm', ['locale' => app()->getLocale()]) }}"
                    class="inv-btn inv-btn--primary"
                    disabled
                    aria-disabled="true"
                >
                    {{ __('invest.plan.confirm') }}
                </button>
            </div>
        </div>
    </form>
    @endif

</div>
@endsection

@push('invest_scripts')
<script src="{{ asset('js/invest/plan.js') }}"></script>
@endpush
