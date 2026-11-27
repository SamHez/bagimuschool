<footer class="site-footer">
    <div class="wrap footer-grid">
        <div>
            <a class="footer-brand" href="{{ route('home', absolute: false) }}">{{ config('site.name') }}</a>
            <p>{{ config('site.location') }}</p>
            <p><a href="tel:{{ config('site.telephone_uri') }}">{{ config('site.phone') }}</a></p>
        </div>
        <nav aria-label="School links">
            <a href="{{ route('about', absolute: false) }}">About</a>
            <a href="{{ route('gallery', absolute: false) }}">Gallery</a>
            <a href="{{ route('news', absolute: false) }}">News</a>
        </nav>
        <nav aria-label="Admissions and contact links">
            <a href="{{ route('admissions', absolute: false) }}">Admissions</a>
            <a href="{{ route('careers', absolute: false) }}">Careers</a>
            <a href="{{ route('contact', absolute: false) }}">Contact</a>
        </nav>
    </div>
    <div class="wrap footer-bottom">
        <small>© {{ now()->year }} {{ config('site.name') }}</small>
        <a href="{{ route('privacy', absolute: false) }}">Privacy</a>
    </div>
</footer>
