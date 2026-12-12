<section class="stats" aria-label="REM Group">
    <div class="container stats-grid">
        @foreach (__('site.stats') as $i => $stat)
        <div class="stat" data-reveal data-reveal-delay="{{ $i * 100 }}">
            <span class="stat-value" data-count-to="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}">{{ $stat['value'] }}{{ $stat['suffix'] }}</span>
            <span class="stat-label">{{ $stat['label'] }}</span>
        </div>
        @endforeach
    </div>
</section>
