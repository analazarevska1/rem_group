<section class="section section-dark section-journey" id="journey">
    <div class="container">
        <div class="section-head" data-reveal>
            <p class="eyebrow eyebrow-light">{{ __('site.journey.eyebrow') }}</p>
            <h2>{{ __('site.journey.title') }}</h2>
            <p class="lead lead-light">{{ __('site.journey.intro') }}</p>
        </div>

        <div class="journey" data-journey data-reveal>
            <div class="journey-track" aria-hidden="true"><span class="journey-fill" data-journey-fill></span></div>

            <ol class="journey-steps">
                @foreach (__('site.journey.steps') as $i => $step)
                <li>
                    <button class="step" type="button" data-step aria-pressed="false">
                        <span class="step-dot">{{ $i + 1 }}</span>
                        <span class="step-title">{{ $step['title'] }}</span>
                        <span class="step-who">{{ $step['who'] }}</span>
                    </button>
                </li>
                @endforeach
            </ol>

            <div class="journey-details" aria-live="polite">
                @foreach (__('site.journey.steps') as $i => $step)
                <div class="journey-detail" data-step-detail>
                    <span class="journey-detail-who">{{ $step['who'] }}</span>
                    <p>{{ $step['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
