@extends('layouts.app')

@section('title', __('site.nav.' . $page) . ' · REM Group')

@section('content')
<section class="page-hero">
    <div class="container">
        <p class="eyebrow eyebrow-light">REM Group</p>
        <h1>{{ __('site.nav.' . $page) }}</h1>
        <p class="lead lead-light">{{ __('site.placeholder.text') }}</p>
        <a class="btn btn-blue" href="{{ route('home') }}">{{ __('site.placeholder.back') }}</a>
    </div>
</section>
@endsection
