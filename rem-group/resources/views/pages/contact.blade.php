@extends('layouts.app')

@section('title', __('site.contact.meta_title'))

@section('content')

{{-- Hero --}}
<section class="page-hero">
    <div class="container">
        <p class="eyebrow eyebrow-light" data-reveal>{{ __('site.contact.hero_eyebrow') }}</p>
        <h1 data-reveal data-reveal-delay="100">{{ __('site.contact.hero_title') }}</h1>
        <p class="lead lead-light" data-reveal data-reveal-delay="200">{{ __('site.contact.hero_text') }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-layout">

            {{-- Info sidebar --}}
            <aside class="contact-info" data-reveal>
                <h3>{{ __('site.footer.contact') }}</h3>
                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <span class="contact-info-label">Email</span>
                        <span class="contact-info-value"><a href="mailto:{{ config('rem.contact.email') }}">{{ config('rem.contact.email') }}</a></span>
                    </div>
                    <div class="contact-info-item">
                        <span class="contact-info-label">{{ __('site.nav.contact') }}</span>
                        <span class="contact-info-value"><a href="tel:{{ str_replace(' ', '', config('rem.contact.phone')) }}">{{ config('rem.contact.phone') }}</a></span>
                    </div>
                    <div class="contact-info-item">
                        <span class="contact-info-label">Instagram</span>
                        <span class="contact-info-value"><a href="https://www.instagram.com/{{ config('rem.contact.instagram') }}/" target="_blank" rel="noopener">{{ config('rem.contact.instagram') }}</a></span>
                    </div>
                    <div class="contact-info-item">
                        <span class="contact-info-label">{{ __('site.footer.address') }}</span>
                        <span class="contact-info-value">{{ __('site.footer.address') }}</span>
                    </div>
                </div>
            </aside>

            {{-- Form --}}
            <div data-reveal data-reveal-delay="150">
                @if (session('success'))
                    <div class="success-card">
                        <h2>{{ __('site.contact.success_title') }}</h2>
                        <p>{{ __('site.contact.success_text', ['phone' => config('rem.contact.phone')]) }}</p>
                        <div style="margin-top: 28px;">
                            <a href="{{ route('home') }}" class="btn btn-blue">{{ __('site.placeholder.back') }}</a>
                        </div>
                    </div>
                @else
                    <h2 style="font-size: clamp(1.6rem,2.8vw,2.2rem); margin-bottom: 28px;">{{ __('site.contact.form_heading') }}</h2>

                    @if ($errors->any())
                    <ul class="form-errors-block" style="margin-bottom: 24px;">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    @endif

                    <form class="inquiry-form" method="POST" action="{{ route('contact.submit') }}" novalidate>
                        @csrf
                        @if (request('property'))
                        <input type="hidden" name="property" value="{{ request('property') }}">
                        @endif

                        <div class="form-row">
                            <div class="form-field">
                                <label class="form-label" for="name">{{ __('site.contact.name_label') }}</label>
                                <input class="form-input {{ $errors->has('name') ? 'is-error' : '' }}" type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
                                @error('name')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="email">{{ __('site.contact.email_label') }}</label>
                                <input class="form-input {{ $errors->has('email') ? 'is-error' : '' }}" type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                                @error('email')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-field">
                                <label class="form-label" for="phone">{{ __('site.contact.phone_label') }}</label>
                                <input class="form-input" type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel">
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="service">{{ __('site.contact.service_label') }}</label>
                                <select class="form-select {{ $errors->has('service') ? 'is-error' : '' }}" id="service" name="service" required>
                                    <option value="">{{ __('site.contact.service_placeholder') }}</option>
                                    @foreach (__('site.contact.services') as $key => $label)
                                    <option value="{{ $key }}" {{ old('service', request('service')) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('service')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="form-field">
                            <label class="form-label" for="message">{{ __('site.contact.message_label') }}</label>
                            <textarea class="form-textarea {{ $errors->has('message') ? 'is-error' : '' }}" id="message" name="message" required placeholder="{{ __('site.contact.message_placeholder') }}">{{ old('message') }}</textarea>
                            @error('message')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <button type="submit" class="btn btn-dark">{{ __('site.contact.submit') }}</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
