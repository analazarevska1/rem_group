@extends('layouts.invest')
@section('title', __('invest.admin.audit_log'))

@section('invest_content')
<div class="inv-page inv-page--wide">
    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.admin.audit_log') }}</h1>
    </div>

    <div class="inv-card">
        @if($logs->isEmpty())
        <p style="color:var(--inv-neutral-500);">{{ __('invest.admin.no_logs') }}</p>
        @else
        <div style="overflow-x:auto;">
            <table class="inv-admin-table">
                <thead>
                    <tr>
                        <th>{{ __('invest.admin.date') }}</th>
                        <th>{{ __('invest.admin.user') }}</th>
                        <th>{{ __('invest.admin.action') }}</th>
                        <th>{{ __('invest.admin.subject') }}</th>
                        <th>{{ __('invest.admin.changes') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td style="white-space:nowrap;font-size:0.8125rem;">{{ $log->created_at->format('d.m.Y H:i') }}</td>
                        <td style="font-size:0.8125rem;">{{ $log->user?->name ?? '—' }}</td>
                        <td><code style="font-size:0.8rem;background:var(--inv-neutral-100);padding:1px 4px;border-radius:2px;">{{ $log->action }}</code></td>
                        <td style="font-size:0.8125rem;">{{ $log->subject_type }} #{{ $log->subject_id }}</td>
                        <td style="font-size:0.75rem;max-width:300px;overflow:hidden;">
                            @if($log->changes)
                            <details>
                                <summary style="cursor:pointer;color:var(--inv-neutral-500);">{{ __('invest.admin.view') }}</summary>
                                <pre style="margin:4px 0 0;white-space:pre-wrap;word-break:break-all;font-size:0.7rem;">{{ json_encode($log->changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </details>
                            @else
                            <span style="color:var(--inv-neutral-300);">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:var(--inv-space-lg);">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
