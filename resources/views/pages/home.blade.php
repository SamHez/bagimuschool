@extends('layouts.site')

@section('content')
    @php
        $featuredAlbum = array_key_first($albums = \App\Support\Site::albums());
        $album = $featuredAlbum === null ? null : $albums[$featuredAlbum];
    @endphp

    <x-home-hero />

    <nav class="wrap home-pathways" aria-label="Explore Bagimu">
        <a href="{{ route('early-years', absolute: false) }}">
            <span class="pathway-icon"><x-heroicon-o-sparkles aria-hidden="true" /></span>
            <span><strong>Early Years</strong><small>Play, explore and make friends</small></span>
            <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
        </a>
        <a href="{{ route('primary', absolute: false) }}">
            <span class="pathway-icon"><x-heroicon-o-academic-cap aria-hidden="true" /></span>
            <span><strong>Primary</strong><small>Build confidence and independence</small></span>
            <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
        </a>
        <a href="{{ route('school-life', absolute: false) }}">
            <span class="pathway-icon"><x-heroicon-o-user-group aria-hidden="true" /></span>
            <span><strong>School Life</strong><small>See how pupils and families take part</small></span>
            <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
        </a>
    </nav>

    <section class="wrap section home-intro" aria-labelledby="intro-title">
        <div class="home-intro-media" data-reveal>
            <x-school-photo photo="school-gathering" class="home-intro-photo" sizes="(max-width: 720px) 90vw, (max-width: 1200px) 45vw, 540px" />
            <div class="home-motto">
                <span>Our school motto</span>
                <strong>With God I can</strong>
            </div>
        </div>
        <div class="home-intro-copy" data-reveal>
            <p class="kicker">About Bagimu</p>
            <h2 id="intro-title">Growing together <span>at Bagimu.</span></h2>
            <div class="home-intro-text">
                <p>At Bagimu our chore aim has always been to improve the lives of pupils and their parents through a concerted effort of cooperation with our teachers and the community at large. Our wider mission is to create a warm, loving, secure environment that encourages creativity, curiosity, self-confidence and independence among our pupils so they may become role models of leadership, peace and economic excellence.</p>
                <p>Our commitment to supporting pupils, their families and the wider community was the foundation block when the dream of setting up Bagimu was realized. Bagimu is run the Christian Motto of “With God I can”. Bagimu was Co-founded by Mr and Mrs James Kabengwa after gauging the community needs, with hopes of transforming learners into better citizens of a country with high rates of illiteracy.</p>
            </div>
            <a class="button" href="{{ route('about', absolute: false) }}">More about us <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
    </section>

    <x-school-approach />
    <x-school-objectives />

    <section class="home-learning" aria-labelledby="learning-title">
        <div class="wrap section">
            <div class="section-heading" data-reveal>
                <div>
                    <p class="kicker">Learning at Bagimu</p>
                    <h2 id="learning-title">From play to primary.</h2>
                </div>
                <a class="text-link" href="{{ route('learning', absolute: false) }}">Explore academics <span class="link-arrow" aria-hidden="true"></span></a>
            </div>
            <x-programme-cards />
        </div>
    </section>

    @if ($album)
        <section class="home-gallery" aria-labelledby="life-title">
            <div class="wrap section">
                <div class="section-heading" data-reveal>
                    <div>
                        <p class="kicker">School gallery</p>
                        <h2 id="life-title">Explore Bagimu school life.</h2>
                    </div>
                    <a class="text-link" href="{{ route('school-life', absolute: false).'#gallery' }}">View the gallery <span class="link-arrow" aria-hidden="true"></span></a>
                </div>
                <div class="gallery-slider" data-gallery-marquee>
                    <div class="gallery-track slide-track" data-gallery-group id="home-gallery-photos" tabindex="0" aria-label="School photographs">
                        @if (isset($album['media']))
                            @foreach (array_slice($album['media'], 0, 8) as $index => $image)
                                <x-gallery-link :source="route('gallery.image', ['slug' => $featuredAlbum, 'index' => $index], absolute: false)" :alt="$image['alt']" />
                            @endforeach
                        @else
                            @foreach ($album['photos'] as $photo)
                                <x-gallery-link :photo="$photo" sizes="(max-width: 720px) 75vw, 33vw" />
                            @endforeach
                        @endif
                    </div>
                    <div class="slider-buttons gallery-controls" data-marquee-controls hidden>
                        <button type="button" data-marquee-step="-1" aria-controls="home-gallery-photos" aria-label="Previous photos"><span class="link-arrow arrow-prev" aria-hidden="true"></span></button>
                        <button type="button" data-marquee-step="1" aria-controls="home-gallery-photos" aria-label="Next photos"><span class="link-arrow" aria-hidden="true"></span></button>
                    </div>
                </div>
            </div>
        </section>
        <x-gallery-lightbox />
    @endif

    <section class="wrap section" aria-labelledby="home-news-title">
        <div class="section-heading">
            <h2 id="home-news-title">News and Events</h2>
            <a class="text-link" href="{{ route('news', absolute: false) }}">All updates <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
        @if ($articles->isNotEmpty())
            <x-news-list :articles="$articles" />
        @else
            <p class="lead">School announcements and upcoming dates will appear here.</p>
        @endif
    </section>

    <x-visit-band />
@endsection
