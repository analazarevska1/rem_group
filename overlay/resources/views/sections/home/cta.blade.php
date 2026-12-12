<section class="section section-cta">
    <div class="container">
        <div class="cta-card" data-reveal>
            <h2>{{ __('site.cta.title') }}</h2>
            <p>{{ __('site.cta.text') }}</p>
            <div class="cta-actions">
                <a class="btn btn-blue" href="{{ route('contact') }}">{{ __('site.cta.primary') }} <span aria-hidden="true">→</span></a>
                <a class="btn btn-ghost" href="{{ route('properties') }}">{{ __('site.cta.secondary') }}</a>
            </div>
        </div>
    </div>
</section>
