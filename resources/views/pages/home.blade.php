@extends('layouts.site')

@section('content')
    <section class="wrap home-hero" aria-labelledby="hero-title">
        <div class="hero-copy">
            <p class="kicker">Early years &amp; primary education</p>
            <h1 id="hero-title">A joyful place <em>to grow.</em></h1>
            <p class="lead">At Bagimu, children learn through play, build confidence and discover what they can do in a caring school community.</p>
            <div class="actions">
                <a class="button" href="{{ route('admissions', absolute: false) }}">Explore admissions <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="{{ route('contact', absolute: false) }}">Plan a visit <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <figure class="hero-photo">
            <x-school-photo photo="pupils" sizes="(max-width: 720px) 90vw, (max-width: 1250px) 52vw, 625px" :priority="true" />
            <figcaption>With God I can</figcaption>
        </figure>
    </section>

    <section class="intro-band" aria-labelledby="intro-title">
        <div class="wrap intro-grid">
            <h2 id="intro-title">Small steps.<br>Big discoveries.</h2>
            <div>
                <p>From the first days of school to the primary years, we encourage children to ask questions, try new things and grow in independence.</p>
                <a class="text-link" href="{{ route('about', absolute: false) }}">Get to know Bagimu <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="wrap section" aria-labelledby="learning-title">
        <div class="section-heading" data-reveal>
            <div>
                <p class="kicker">Learning at Bagimu</p>
                <h2 id="learning-title">Find the right start.</h2>
            </div>
            <a class="text-link" href="{{ route('learning', absolute: false) }}">Explore learning <span aria-hidden="true">→</span></a>
        </div>
        <x-programme-cards />
    </section>

    <section class="tinted" aria-labelledby="life-title">
        <div class="wrap section split">
            <div class="measure" data-reveal>
                <h2 id="life-title">Life at Bagimu</h2>
                <p class="lead">Classroom activities, time outdoors and friendships are all part of a day at Bagimu. We welcome families into school life as children learn and grow.</p>
                <a class="text-link" href="{{ route('school-life', absolute: false) }}">Discover school life <span aria-hidden="true">→</span></a>
            </div>
            @if (\App\Support\Site::canShowPupilPhotos())
                <x-school-photo photo="classroom" class="split-photo" />
            @endif
        </div>
    </section>

    @if (config('site.articles') !== [])
        <section class="wrap section" aria-labelledby="home-news-title">
            <div class="section-heading">
                <h2 id="home-news-title">Latest school news</h2>
                <a class="text-link" href="{{ route('news', absolute: false) }}">All news <span aria-hidden="true">→</span></a>
            </div>
            <x-news-list :articles="array_slice(config('site.articles'), 0, 3, true)" />
        </section>
    @endif

    <x-visit-band />
@endsection
