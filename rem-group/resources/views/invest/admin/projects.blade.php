@extends('layouts.invest')
@section('title', __('invest.admin.projects_title'))

@section('invest_content')
@php $locale = app()->getLocale(); @endphp
<div class="inv-page inv-page--wide">
    <div class="inv-page-header">
        <h1 class="inv-page-title">{{ __('invest.admin.projects_title') }}</h1>
    </div>

    @if(session('success'))
    <div class="inv-flash inv-flash--ok" role="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="inv-flash inv-flash--err" role="alert">{{ $errors->first() }}</div>
    @endif

    {{-- Create project form --}}
    <div class="inv-card">
        <h2 class="inv-section-title">{{ __('invest.admin.add_project') }}</h2>
        <form method="POST" action="{{ route('invest.admin.projects.store', ['locale' => $locale]) }}" novalidate>
            @csrf
            <div class="inv-form-row">
                <div style="flex:1;">
                    <label class="inv-label">{{ __('invest.admin.title_mk') }}</label>
                    <input type="text" name="title_mk" class="inv-input" value="{{ old('title_mk') }}" required>
                </div>
                <div style="flex:1;">
                    <label class="inv-label">{{ __('invest.admin.title_en') }}</label>
                    <input type="text" name="title_en" class="inv-input" value="{{ old('title_en') }}" required>
                </div>
            </div>
            <div class="inv-form-row" style="margin-top:var(--inv-space-sm);">
                <div style="flex:1;">
                    <label class="inv-label">{{ __('invest.projects.category') }}</label>
                    <select name="category_id" class="inv-input" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $locale === 'mk' ? $cat->name_mk : $cat->name_en }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1;">
                    <label class="inv-label">{{ __('invest.projects.location') }}</label>
                    <input type="text" name="location" class="inv-input" value="{{ old('location') }}" required>
                </div>
                <div>
                    <label class="inv-label">{{ __('invest.admin.status') }}</label>
                    <select name="status" class="inv-input">
                        <option value="active">{{ __('invest.projects.active') }}</option>
                        <option value="completed">{{ __('invest.projects.completed') }}</option>
                    </select>
                </div>
            </div>
            <div class="inv-form-row" style="margin-top:var(--inv-space-sm);">
                <div>
                    <label class="inv-label">{{ __('invest.admin.invested_eur') }}</label>
                    <input type="number" name="invested_amount" class="inv-input" value="{{ old('invested_amount', 0) }}" min="0" step="1000" required>
                </div>
                <div>
                    <label class="inv-label">{{ __('invest.admin.target_value_eur') }}</label>
                    <input type="number" name="target_value" class="inv-input" value="{{ old('target_value', 0) }}" min="0" step="1000" required>
                </div>
                <div>
                    <label class="inv-label">{{ __('invest.admin.target_return_pct') }}</label>
                    <input type="number" name="target_return_percent" class="inv-input" value="{{ old('target_return_percent', 0) }}" step="0.01" required>
                </div>
                <div>
                    <label class="inv-label">{{ __('invest.admin.progress_pct') }}</label>
                    <input type="number" name="progress_percent" class="inv-input" value="{{ old('progress_percent', 0) }}" min="0" max="100" step="1" required>
                </div>
            </div>
            <div class="inv-form-row" style="margin-top:var(--inv-space-sm);">
                <div style="flex:1;">
                    <label class="inv-label">{{ __('invest.admin.desc_mk') }}</label>
                    <textarea name="description_mk" class="inv-input" rows="3" style="width:100%;resize:vertical;" required>{{ old('description_mk') }}</textarea>
                </div>
                <div style="flex:1;">
                    <label class="inv-label">{{ __('invest.admin.desc_en') }}</label>
                    <textarea name="description_en" class="inv-input" rows="3" style="width:100%;resize:vertical;" required>{{ old('description_en') }}</textarea>
                </div>
            </div>
            <div style="margin-top:var(--inv-space-lg);">
                <button type="submit" class="inv-btn inv-btn--primary">{{ __('invest.admin.add_project') }}</button>
            </div>
        </form>
    </div>

    {{-- Projects table --}}
    <div class="inv-card" style="margin-top:var(--inv-space-xl);">
        <div style="overflow-x:auto;">
            <table class="inv-admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('invest.admin.col_title') }}</th>
                        <th>{{ __('invest.projects.category') }}</th>
                        <th>{{ __('invest.projects.location') }}</th>
                        <th>{{ __('invest.admin.status') }}</th>
                        <th class="text-right">{{ __('invest.projects.progress') }}</th>
                        <th>{{ __('invest.admin.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td>{{ $project->id }}</td>
                        <td>{{ $locale === 'mk' ? $project->title_mk : $project->title_en }}</td>
                        <td style="font-size:0.8125rem;color:var(--inv-neutral-500);">{{ $locale === 'mk' ? $project->category->name_mk : $project->category->name_en }}</td>
                        <td>{{ $project->location }}</td>
                        <td><span class="inv-badge inv-badge--{{ $project->status }}">{{ __('invest.projects.' . $project->status) }}</span></td>
                        <td class="text-right">{{ $project->progress_percent }}%</td>
                        <td>
                            <form method="POST" action="{{ route('invest.admin.projects.update', ['locale' => $locale, 'project' => $project->id]) }}" style="display:inline;">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $project->status === 'active' ? 'completed' : 'active' }}">
                                <input type="hidden" name="invested_amount" value="{{ $project->invested_amount }}">
                                <input type="hidden" name="target_value" value="{{ $project->target_value }}">
                                <input type="hidden" name="target_return_percent" value="{{ $project->target_return_percent }}">
                                <input type="hidden" name="progress_percent" value="{{ $project->progress_percent }}">
                                <button type="submit" class="inv-btn inv-btn--ghost" style="font-size:0.75rem;padding:2px 8px;">{{ __('invest.admin.toggle_status') }}</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--inv-neutral-500);padding:2rem;">{{ __('invest.projects.no_projects') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
