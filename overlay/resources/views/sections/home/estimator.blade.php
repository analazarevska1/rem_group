<section class="section section-estimator" id="estimator">
    <div class="container estimator-wrap">
        <div class="section-head" data-reveal>
            <p class="eyebrow">{{ __('site.estimator.eyebrow') }}</p>
            <h2>{{ __('site.estimator.title') }}</h2>
            <p class="lead">{{ __('site.estimator.text') }}</p>
        </div>

        <div class="estimator" data-estimator data-reveal>
            <div class="estimator-controls">
                <div class="segmented segmented-sm" role="tablist">
                    <span class="segmented-pill" data-mode-pill aria-hidden="true"></span>
                    <button type="button" role="tab" data-mode="short" aria-selected="true">{{ __('site.estimator.mode_short') }}</button>
                    <button type="button" role="tab" data-mode="long" aria-selected="false">{{ __('site.estimator.mode_long') }}</button>
                </div>

                <div class="field-group" data-mode-group="short">
                    <label class="field">
                        <span class="field-top"><span>{{ __('site.estimator.nightly') }}</span><output data-val="rate">€90</output></span>
                        <input type="range" min="30" max="300" step="5" value="90" data-input="rate">
                    </label>
                    <label class="field">
                        <span class="field-top"><span>{{ __('site.estimator.nights') }}</span><output data-val="nights">18</output></span>
                        <input type="range" min="4" max="28" step="1" value="18" data-input="nights">
                    </label>
                </div>

                <div class="field-group" data-mode-group="long" hidden>
                    <label class="field">
                        <span class="field-top"><span>{{ __('site.estimator.rent') }}</span><output data-val="rent">€450</output></span>
                        <input type="range" min="150" max="1500" step="10" value="450" data-input="rent">
                    </label>
                </div>

                <p class="estimator-note">{{ __('site.estimator.note') }}</p>
            </div>

            <div class="estimator-results" aria-live="polite">
                <div class="result-row">
                    <span>{{ __('site.estimator.gross') }}</span>
                    <strong data-out="gross">€0</strong>
                </div>
                <div class="result-row">
                    <span>{{ __('site.estimator.fee') }}
                        <small data-fee-note="short">{{ __('site.estimator.fee_short') }}</small>
                        <small data-fee-note="long" hidden>{{ __('site.estimator.fee_long') }}</small>
                    </span>
                    <strong data-out="fee">€0</strong>
                </div>

                <div class="result-net">
                    <span>{{ __('site.estimator.net') }}</span>
                    <strong data-out="net">€0</strong>
                    <small>{{ __('site.estimator.month') }} · <b data-out="year">€0</b> {{ __('site.estimator.year') }}</small>
                </div>

                <div class="split-bar" aria-hidden="true">
                    <span class="split-net" data-bar></span>
                </div>

                <a class="btn btn-dark" href="{{ route('contact') }}">{{ __('site.estimator.cta') }} <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </div>
</section>
