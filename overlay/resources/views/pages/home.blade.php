@extends('layouts.app')

@section('content')
    @include('sections.home.hero')
    @include('sections.home.stats')
    @include('sections.home.ecosystem')
    @include('sections.home.journey')
    @include('sections.home.paths')
    @include('sections.home.estimator')
    @include('sections.home.cta')
@endsection
