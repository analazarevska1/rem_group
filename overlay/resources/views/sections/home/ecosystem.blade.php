<section class="section section-eco" id="ecosystem">
    <div class="container">
        <div class="section-head" data-reveal>
            <p class="eyebrow">{{ __('site.ecosystem.eyebrow') }}</p>
            <h2>{{ __('site.ecosystem.title') }}</h2>
            <p class="lead">{{ __('site.ecosystem.intro') }}</p>
        </div>

        <div class="eco" data-eco data-reveal>
            <div class="eco-tabs" role="tablist" aria-orientation="vertical" aria-label="{{ __('site.ecosystem.eyebrow') }}">
                <span class="eco-indicator" data-eco-indicator aria-hidden="true"></span>
                @foreach (__('site.ecosystem.items') as $i => $item)
                <button class="eco-tab" type="button" role="tab" id="eco-tab-{{ $i }}" aria-controls="eco-panel-{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">
                    <span class="eco-tab-name">{{ $item['name'] }}</span>
                    <span class="eco-tab-tag">{{ $item['tag'] }}</span>
                </button>
                @endforeach
            </div>

            <div class="eco-panels">
                @foreach (__('site.ecosystem.items') as $i => $item)
                <article class="eco-panel" role="tabpanel" id="eco-panel-{{ $i }}" aria-labelledby="eco-tab-{{ $i }}">
                    <p class="eco-kicker">{{ $item['tag'] }}</p>
                    <h3>{{ $item['name'] }}</h3>
                    <p class="eco-text">{{ $item['text'] }}</p>
                    <ul class="chips">
                        @foreach ($item['points'] as $point)
                        <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                    <a class="btn btn-blue" href="{{ route('contact') }}">{{ __('site.ecosystem.cta') }} {{ $item['name'] }} <span aria-hidden="true">→</span></a>
                </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
