<footer class="site-footer">
    <svg class="footer-doodle footer-doodle-flower" viewBox="0 0 160 160" aria-hidden="true" focusable="false">
        <path d="M80 74c-29-45-3-69 6-40 4 10 3 27-1 42 34-40 62-26 41-9-9 7-24 11-38 14 50 4 53 33 26 29-11-2-21-11-30-25 15 50-11 63-19 36-3-10 1-24 10-37-36 34-58 12-37-5 10-6 23-6 38 1z" />
    </svg>
    <svg class="footer-doodle footer-doodle-plane" viewBox="0 0 160 160" aria-hidden="true" focusable="false">
        <path d="M16 120c24 9 46 3 48-15 2-16-23-16-20-2 3 12 31 9 54-17m-25-21 66-19-29 51-12-21-25-11zm25 11 41-30" />
    </svg>
    <div class="wrap footer-grid">
        <div class="footer-about">
            <a class="footer-brand" href="{{ route('home', absolute: false) }}">
                <img src="{{ asset('images/bagimu-crest.png') }}" width="45" height="50" alt="" loading="lazy">
                <span>{{ config('site.name') }}</span>
            </a>
            <p>Early years and primary education rooted in play, curiosity and community in Bbira–Nakabugo.</p>
            <div class="footer-social" aria-label="Social media">
                @foreach (['Facebook', 'Instagram', 'YouTube'] as $network)
                    @if ($url = config('site.socials.'.$network))
                        <a href="{{ $url }}" aria-label="{{ $network }}"><x-social-icon :network="$network" /></a>
                    @else
                        <span title="{{ $network }} link pending" aria-label="{{ $network }} link pending"><x-social-icon :network="$network" /></span>
                    @endif
                @endforeach
            </div>
        </div>
        <nav aria-label="Our school">
            <strong class="footer-heading">Our School</strong>
            <a href="{{ route('about', absolute: false) }}">About Bagimu</a>
            <a href="{{ route('learning', absolute: false) }}">Academics</a>
            <a href="{{ route('school-life', absolute: false) }}">School Life</a>
            <a href="{{ route('school-life', absolute: false).'#gallery' }}">Gallery</a>
        </nav>
        <nav aria-label="Helpful links">
            <strong class="footer-heading">Helpful Links</strong>
            <a href="{{ route('admissions', absolute: false) }}">Admissions</a>
            <a href="{{ route('news', absolute: false) }}">News and Events</a>
            <a href="{{ route('careers', absolute: false) }}">Careers</a>
            <a href="{{ route('contact', ['visit' => 1], absolute: false) }}#enquiry">Plan a visit</a>
        </nav>
        <address class="footer-contact">
            <strong class="footer-heading">Contact</strong>
            <a href="{{ \App\Support\Site::mapUrl() }}"><x-heroicon-o-map-pin aria-hidden="true" /><span>{{ \App\Support\Site::address() }}<br>{{ \App\Support\Site::location() }}</span></a>
            <a href="tel:{{ \App\Support\Site::telephone() }}"><x-heroicon-o-phone aria-hidden="true" /><span>{{ \App\Support\Site::phone() }}</span></a>
            <a href="mailto:{{ \App\Support\Site::email() }}"><x-heroicon-o-envelope aria-hidden="true" /><span>{{ \App\Support\Site::email() }}</span></a>
        </address>
    </div>
    <div class="wrap footer-bottom">
        <small>© {{ now()->year }} {{ config('site.name') }}</small>
        <a href="https://swavemedia.co/" target="_blank" rel="noopener noreferrer">Powered by <strong>Swave Media</strong></a>
    </div>
</footer>
<a href="#top" class="back-to-top" aria-label="Back to top" data-back-to-top hidden><span class="link-arrow" aria-hidden="true"></span></a>
