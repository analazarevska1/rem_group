<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="{{ route('home') }}" aria-label="REM Group">
                <span class="brand-mark">REM</span>
                <span class="brand-sub">GROUP</span>
            </a>
            <p>{{ __('site.footer.tagline') }}</p>
        </div>

        <div>
            <h2 class="footer-title">{{ __('site.footer.explore') }}</h2>
            <ul class="footer-links">
                <li><a href="{{ route('properties') }}">{{ __('site.nav.properties') }}</a></li>
                <li><a href="{{ route('services') }}">{{ __('site.nav.services') }}</a></li>
                <li><a href="{{ route('invest.login', ['locale' => app()->getLocale()]) }}">{{ __('site.nav.invest') }}</a></li>
                <li><a href="{{ route('about') }}">{{ __('site.nav.about') }}</a></li>
            </ul>
        </div>

        <div>
            <h2 class="footer-title">{{ __('site.footer.contact') }}</h2>
            <ul class="footer-links">
                <li><a href="mailto:{{ config('rem.contact.email') }}">{{ config('rem.contact.email') }}</a></li>
                <li><a href="tel:{{ str_replace(' ', '', config('rem.contact.phone')) }}">{{ config('rem.contact.phone') }}</a></li>
                <li><a href="https://www.instagram.com/{{ config('rem.contact.instagram') }}/" target="_blank" rel="noopener">Instagram</a></li>
                <li>{{ __('site.footer.address') }}</li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <span>{{ __('site.footer.rights', ['year' => date('Y')]) }}</span>
        <span>{{ __('site.footer.credit') }}</span>
    </div>
</footer>
