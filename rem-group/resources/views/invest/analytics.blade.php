@extends('layouts.invest')
@section('title', __('invest.analytics.title'))

@section('invest_content')
@php
    $locale     = app()->getLocale();
    $catColors  = ['#C9B48A','#2F7D5B','#1E3A5F','#8A8678','#DDD0AE','#3A9B70'];
    $years      = [2020, 2021, 2022, 2023, 2024];
    $svgW       = 400;
    $svgH       = 200;
    $padL       = 40; $padR = 20; $padT = 20; $padB = 30;
    $plotW      = $svgW - $padL - $padR;
    $plotH      = $svgH - $padT - $padB;
    $xStep      = $plotW / (count($years) - 1);

    // Gather all return values to calculate Y scale
    $allReturns = [];
    foreach ($perfByCategory as $perfs) {
        foreach ($perfs as $p) { $allReturns[] = (float) $p->return_percent; }
    }
    $minR = min($allReturns) - 1;
    $maxR = max($allReturns) + 1;
    $rangeR = $maxR - $minR ?: 1;

    function yPos(float $val, float $minR, float $rangeR, int $padT, int $plotH): float {
        return $padT + $plotH - (($val - $minR) / $rangeR) * $plotH;
    }
@endphp

<div class="inv-page">
    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.analytics.title') }}</h1>
        <span class="inv-demo-badge">{{ __('invest.general.demo_badge') }}</span>
    </div>

    {{-- Prominent disclaimer --}}
    <div class="inv-disclaimer" role="note">
        <strong>{{ __('invest.analytics.disclaimer') }}</strong>
    </div>

    {{-- Line chart --}}
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <h2 class="inv-section-title">{{ __('invest.analytics.chart_title') }}</h2>
        <div class="inv-chart-wrap">
            <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" width="{{ $svgW }}" height="{{ $svgH }}" aria-label="{{ __('invest.analytics.chart_title') }}" role="img">
                {{-- Grid lines --}}
                @foreach([0, 5, 10, 15] as $gridVal)
                @php $gy = round(yPos((float)$gridVal, $minR, $rangeR, $padT, $plotH)); @endphp
                @if($gy >= $padT && $gy <= $padT + $plotH)
                <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - $padR }}" y2="{{ $gy }}" stroke="#E5E3DD" stroke-width="1"/>
                <text x="{{ $padL - 4 }}" y="{{ $gy + 4 }}" font-size="9" fill="#8A8678" text-anchor="end">{{ $gridVal }}%</text>
                @endif
                @endforeach

                {{-- Zero line --}}
                @if($minR < 0)
                @php $zeroY = round(yPos(0, $minR, $rangeR, $padT, $plotH)); @endphp
                <line x1="{{ $padL }}" y1="{{ $zeroY }}" x2="{{ $svgW - $padR }}" y2="{{ $zeroY }}" stroke="#CCC9C0" stroke-width="1" stroke-dasharray="3,3"/>
                @endif

                {{-- Category lines --}}
                @foreach($categories as $ci => $cat)
                @php
                    $perfs = $perfByCategory[$cat->id];
                    $pts   = [];
                    foreach ($years as $yi => $yr) {
                        $p = $perfs->firstWhere('year', $yr);
                        if ($p) {
                            $px = $padL + $yi * $xStep;
                            $py = yPos((float)$p->return_percent, $minR, $rangeR, $padT, $plotH);
                            $pts[] = round($px, 1) . ',' . round($py, 1);
                        }
                    }
                    $color = $catColors[$ci % count($catColors)];
                @endphp
                @if(count($pts) >= 2)
                <polyline
                    points="{{ implode(' ', $pts) }}"
                    fill="none"
                    stroke="{{ $color }}"
                    stroke-width="1.5"
                    stroke-linejoin="round"
                />
                @foreach($pts as $pti => $ptStr)
                @php [$px, $py] = explode(',', $ptStr); @endphp
                <circle cx="{{ $px }}" cy="{{ $py }}" r="3" fill="{{ $color }}"/>
                @endforeach
                @endif
                @endforeach

                {{-- X axis year labels --}}
                @foreach($years as $yi => $yr)
                @php $lx = $padL + $yi * $xStep; @endphp
                <text x="{{ $lx }}" y="{{ $svgH - 5 }}" font-size="9" fill="#8A8678" text-anchor="middle">{{ $yr }}</text>
                @endforeach
            </svg>
        </div>

        {{-- Chart legend --}}
        <div class="inv-donut-legend" style="margin-top:var(--inv-space-md);">
            @foreach($categories as $ci => $cat)
            <div class="inv-legend-item">
                <span class="inv-legend-dot" style="background:{{ $catColors[$ci % count($catColors)] }};"></span>
                <span class="inv-legend-name">{{ $locale === 'mk' ? $cat->name_mk : $cat->name_en }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Performance table --}}
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <h2 class="inv-section-title">{{ __('invest.analytics.performance') }}</h2>
        <div style="overflow-x:auto;">
            <table class="inv-table">
                <thead>
                    <tr>
                        <th>{{ __('invest.plan.category') }}</th>
                        @foreach($years as $yr)
                        <th class="text-right">{{ $yr }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $ci => $cat)
                    <tr>
                        <td>
                            <span class="inv-legend-dot" style="background:{{ $catColors[$ci % count($catColors)] }};display:inline-block;"></span>
                            {{ $locale === 'mk' ? $cat->name_mk : $cat->name_en }}
                        </td>
                        @foreach($years as $yr)
                        @php $p = $perfByCategory[$cat->id]->firstWhere('year', $yr); @endphp
                        <td class="text-right">
                            @if($p)
                            <span class="{{ $p->return_percent >= 0 ? 'inv-positive' : 'inv-negative' }}">
                                {{ number_format($p->return_percent, 2) }}%
                            </span>
                            <span class="inv-figure-label">{{ __('invest.general.' . $p->figure_type) }}</span>
                            @else
                            <span style="color:var(--inv-neutral-300);">—</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Weighted illustrative return --}}
    @if($plan && $weightedReturn !== null)
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <h2 class="inv-section-title">{{ __('invest.analytics.weighted_return') }}</h2>
        <p style="font-size:0.8125rem;color:var(--inv-neutral-500);margin-bottom:var(--inv-space-lg);">
            {{ __('invest.analytics.formula_note') }}
        </p>

        <div style="overflow-x:auto;">
            <table class="inv-table">
                <thead>
                    <tr>
                        <th>{{ __('invest.plan.category') }}</th>
                        <th class="text-right">{{ __('invest.analytics.allocation') }}</th>
                        <th class="text-right">{{ __('invest.analytics.return') }}</th>
                        <th>{{ __('invest.analytics.figure_type') }}</th>
                        <th class="text-right">{{ __('invest.analytics.contribution') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($weightedBreakdown as $row)
                    <tr>
                        <td>{{ $locale === 'mk' ? $row['category']->name_mk : $row['category']->name_en }}</td>
                        <td class="text-right">{{ number_format($row['percent'], 2) }}%</td>
                        <td class="text-right {{ $row['return'] >= 0 ? 'inv-positive' : 'inv-negative' }}">{{ number_format($row['return'], 2) }}%</td>
                        <td><span class="inv-figure-label">{{ __('invest.general.' . $row['type']) }}</span></td>
                        <td class="text-right {{ $row['contribution'] >= 0 ? 'inv-positive' : 'inv-negative' }}">{{ number_format($row['contribution'], 4) }}%</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4"><strong>{{ __('invest.analytics.total') }}</strong></td>
                        <td class="text-right"><strong class="{{ $weightedReturn >= 0 ? 'inv-positive' : 'inv-negative' }}">{{ number_format($weightedReturn, 4) }}%</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="inv-weighted-return" style="margin-top:var(--inv-space-xl);">
            <span style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--inv-neutral-500);">{{ __('invest.analytics.weighted_return') }}</span>
            <div style="font-family:var(--inv-font-serif);font-size:3rem;font-weight:600;color:{{ $weightedReturn >= 0 ? 'var(--inv-emerald)' : 'var(--inv-red)' }};font-variant-numeric:tabular-nums;line-height:1.1;">
                {{ number_format($weightedReturn, 2) }}%
            </div>
            <span class="inv-demo-badge">{{ __('invest.general.demo_badge') }}</span>
        </div>

        <p class="inv-plan-note" style="margin-top:var(--inv-space-lg);">{{ __('invest.analytics.disclaimer') }}</p>
    </div>
    @else
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <p style="color:var(--inv-neutral-500);">{{ __('invest.analytics.no_plan') }}</p>
    </div>
    @endif

</div>
@endsection
