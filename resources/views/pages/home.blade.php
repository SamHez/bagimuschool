@extends('layouts.site')

@section('content')
    @php
        $featuredAlbum = array_key_first($albums = \App\Support\Site::albums());
        $album = $featuredAlbum === null ? null : $albums[$featuredAlbum];
    @endphp

    <section class="home-hero" aria-labelledby="hero-title">
        <x-school-photo photo="welcome" class="home-hero-image" sizes="100vw" :priority="true" />
        <div class="wrap home-hero-inner">
            <div class="hero-copy">
                <p class="kicker">Early years and primary school · Wakiso</p>
                <h1 id="hero-title">A joyful place <span>to grow.</span></h1>
                <p class="lead">Children learn through play, build confidence and discover what they can do in a caring school community.</p>
                <div class="actions">
                    <a class="button hero-action" href="{{ route('admissions', absolute: false) }}">Explore admissions <span class="link-arrow" aria-hidden="true"></span></a>
                    <a class="button hero-secondary" href="{{ route('contact', ['visit' => 1], absolute: false) }}#enquiry">Plan a visit</a>
                </div>
            </div>
        </div>
    </section>

    <nav class="wrap home-pathways" aria-label="Explore Bagimu">
        <a href="{{ route('early-years', absolute: false) }}">
            <span><strong>Early Years</strong><small>Play, explore and make friends</small></span>
            <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
        </a>
        <a href="{{ route('primary', absolute: false) }}">
            <span><strong>Primary</strong><small>Build confidence and independence</small></span>
            <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
        </a>
        <a href="{{ route('school-life', absolute: false) }}">
            <span><strong>School Life</strong><small>See how pupils and families take part</small></span>
            <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
        </a>
    </nav>

    <section class="wrap section home-intro" aria-labelledby="intro-title">
        <div class="home-intro-media" data-reveal>
            <x-school-photo photo="classroom" class="home-intro-photo" sizes="(max-width: 720px) 90vw, (max-width: 1200px) 45vw, 540px" />
            <div class="home-motto">
                <span>Our school motto</span>
                <strong>With God I can</strong>
            </div>
        </div>
        <div class="home-intro-copy" data-reveal>
            <p class="kicker">About Bagimu</p>
            <h2 id="intro-title">A school built with <span>its community.</span></h2>
            <p class="lead">Mr and Mrs James Kabengwa founded Bagimu in Bbira–Nakabugo to meet a need expressed by local families. Today, teachers and parents work together to help children grow in confidence and independence.</p>
            <a class="text-link" href="{{ route('about', absolute: false) }}">Read our story <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
    </section>

    <section class="home-mission" aria-labelledby="mission-title">
        <div class="wrap home-mission-inner">
            <div data-reveal>
                <p class="kicker">Our mission</p>
                <h2 id="mission-title">A place to ask questions and try new things.</h2>
            </div>
            <p data-reveal>We aim to give children a warm, secure place to explore, be creative and take on more responsibility as they grow.</p>
        </div>
    </section>

    <section class="wrap section home-learning" aria-labelledby="learning-title">
        <div class="section-heading" data-reveal>
            <div>
                <p class="kicker">Learning at Bagimu</p>
                <h2 id="learning-title">From first steps to primary school.</h2>
            </div>
            <a class="text-link" href="{{ route('learning', absolute: false) }}">Explore learning <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
        <x-programme-cards />
    </section>

    @if ($album)
        <section class="home-gallery" aria-labelledby="life-title">
            <div class="wrap section">
                <div class="section-heading" data-reveal>
                    <div>
                        <p class="kicker">School gallery</p>
                        <h2 id="life-title">A day at Bagimu.</h2>
                    </div>
                    <a class="text-link" href="{{ route('gallery', absolute: false) }}">View the gallery <span class="link-arrow" aria-hidden="true"></span></a>
                </div>
                <div class="home-mosaic" data-reveal>
                    @if (isset($album['media']))
                        @foreach (array_slice($album['media'], 0, 3) as $index => $image)
                            <img src="{{ route('gallery.image', ['slug' => $featuredAlbum, 'index' => $index], absolute: false) }}"
                                alt="{{ $image['alt'] }}" loading="lazy" decoding="async">
                        @endforeach
                    @else
                        @foreach (['pupils', 'admissions', 'classmates'] as $photo)
                            <x-school-photo :photo="$photo" sizes="(max-width: 620px) 90vw, 50vw" />
                        @endforeach
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($articles->isNotEmpty())
        <section class="wrap section" aria-labelledby="home-news-title">
            <div class="section-heading">
                <h2 id="home-news-title">Latest school news</h2>
                <a class="text-link" href="{{ route('news', absolute: false) }}">All news <span class="link-arrow" aria-hidden="true"></span></a>
            </div>
            <x-news-list :articles="$articles" />
        </section>
    @endif

    <x-visit-band />
@endsection
