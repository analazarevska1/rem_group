<section class="section section-paths" id="paths">
    <div class="container">
        <div class="section-head center" data-reveal>
            <p class="eyebrow">{{ __('site.paths.eyebrow') }}</p>
            <h2>{{ __('site.paths.title') }}</h2>
        </div>

        <div class="paths" data-paths data-reveal>
            <div class="segmented" role="tablist">
                <span class="segmented-pill" data-path-pill aria-hidden="true"></span>
                <button type="button" role="tab" data-path-btn aria-selected="true">{{ __('site.paths.tab_owners') }}</button>
                <button type="button" role="tab" data-path-btn aria-selected="false">{{ __('site.paths.tab_seekers') }}</button>
            </div>

            <div class="path-panel" data-path-panel>
                <div class="path-intro">
                    <h3>{{ __('site.paths.owners.title') }}</h3>
                    <p>{{ __('site.paths.owners.text') }}</p>
                    <a class="btn btn-dark" href="{{ route('services') }}">{{ __('site.paths.owners.cta') }} <span aria-hidden="true">→</span></a>
                </div>
                <ul class="path-list">
                    @foreach (__('site.paths.owners.items') as $i => $item)
                    <li><span class="path-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="path-panel" data-path-panel>
                <div class="path-intro">
                    <h3>{{ __('site.paths.seekers.title') }}</h3>
                    <p>{{ __('site.paths.seekers.text') }}</p>
                    <a class="btn btn-dark" href="{{ route('properties') }}">{{ __('site.paths.seekers.cta') }} <span aria-hidden="true">→</span></a>
                </div>
                <ul class="path-list">
                    @foreach (__('site.paths.seekers.items') as $i => $item)
                    <li><span class="path-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
