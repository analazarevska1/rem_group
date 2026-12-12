@extends('layouts.invest')
@section('title', __('invest.admin.inquiries_title'))

@section('invest_content')
@php $locale = app()->getLocale(); @endphp
<div class="inv-page inv-page--wide">
    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.admin.inquiries_title') }}</h1>
        <a href="{{ route('invest.admin.inquiries.export', array_merge(['locale' => $locale], request()->only(['status','service','search']))) }}"
           class="inv-btn inv-btn--ghost" style="font-size:0.8125rem;">
            ↓ {{ __('invest.admin.export_csv') }}
        </a>
    </div>

    @if(session('success'))
    <div class="inv-flash inv-flash--ok" role="alert">{{ session('success') }}</div>
    @endif

    {{-- Filters --}}
    <form method="GET" action="{{ route('invest.admin.inquiries', ['locale' => $locale]) }}"
          class="inv-search-row" style="margin-bottom:var(--inv-space-lg);flex-wrap:wrap;gap:var(--inv-space-sm);">
        <input type="text" name="search" class="inv-input" style="max-width:220px;"
               placeholder="{{ __('invest.admin.search_placeholder') }}"
               value="{{ $filters['search'] ?? '' }}">
        <select name="status" class="inv-input" style="max-width:160px;">
            <option value="">{{ __('invest.admin.all_statuses') }}</option>
            <option value="new"       {{ ($filters['status'] ?? '') === 'new'       ? 'selected' : '' }}>{{ __('invest.admin.inq_status_new') }}</option>
            <option value="contacted" {{ ($filters['status'] ?? '') === 'contacted' ? 'selected' : '' }}>{{ __('invest.admin.inq_status_contacted') }}</option>
            <option value="closed"    {{ ($filters['status'] ?? '') === 'closed'    ? 'selected' : '' }}>{{ __('invest.admin.inq_status_closed') }}</option>
        </select>
        <select name="service" class="inv-input" style="max-width:200px;">
            <option value="">{{ __('invest.admin.all_services') }}</option>
            @foreach($services as $svc)
            <option value="{{ $svc }}" {{ ($filters['service'] ?? '') === $svc ? 'selected' : '' }}>{{ $svc }}</option>
            @endforeach
        </select>
        <button type="submit" class="inv-btn inv-btn--ghost">{{ __('invest.projects.search') }}</button>
        @if(array_filter($filters))
        <a href="{{ route('invest.admin.inquiries', ['locale' => $locale]) }}" class="inv-btn inv-btn--ghost">✕</a>
        @endif
    </form>

    <div class="inv-card">
        <div style="overflow-x:auto;">
            <table class="inv-admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('invest.admin.name') }}</th>
                        <th>{{ __('invest.admin.email') }}</th>
                        <th>{{ __('invest.admin.service') }}</th>
                        <th style="max-width:260px;">{{ __('invest.admin.message') }}</th>
                        <th>{{ __('invest.admin.date') }}</th>
                        <th>{{ __('invest.admin.status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $inq)
                    <tr>
                        <td style="font-size:0.8125rem;color:var(--inv-neutral-500);">{{ $inq->id }}</td>
                        <td>{{ $inq->name }}</td>
                        <td style="font-size:0.8125rem;">{{ $inq->email }}</td>
                        <td style="font-size:0.8125rem;">{{ $inq->service }}</td>
                        <td style="font-size:0.8125rem;max-width:260px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;">
                            {{ Str::limit($inq->message, 80) }}
                        </td>
                        <td style="white-space:nowrap;font-size:0.8125rem;">{{ $inq->created_at->format('d.m.Y H:i') }}</td>
                        <td><span class="inv-badge {{ $inq->statusBadgeClass() }}">{{ __('invest.admin.inq_status_' . $inq->status) }}</span></td>
                        <td>
                            <a href="{{ route('invest.admin.inquiries.show', ['locale' => $locale, 'inquiry' => $inq->id]) }}"
                               class="inv-btn inv-btn--ghost" style="font-size:0.75rem;padding:2px 10px;">
                                {{ __('invest.projects.detail') }} →
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center;color:var(--inv-neutral-500);padding:2rem;">
                            {{ __('invest.admin.no_inquiries') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($inquiries->hasPages())
        <div style="margin-top:var(--inv-space-lg);">
            {{ $inquiries->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
