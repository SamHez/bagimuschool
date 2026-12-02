@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="campus" lead="A school rooted in its community in Bbira–Nakabugo, Wakiso." />

    <section class="wrap section split story-section" aria-labelledby="story-title">
        <div class="measure" data-reveal>
            <p class="kicker">Rooted in Bbira–Nakabugo</p>
            <h2 id="story-title">Our story</h2>
            <p>Mr and Mrs James Kabengwa co-founded Bagimu in response to local families’ need for education. The school was built around the idea that teachers, parents and the community can work together to help children thrive.</p>
            <p>The school recognises that each child has different strengths, interests and challenges. Teachers and support staff help pupils build on their abilities in a safe, caring environment.</p>
        </div>
        <figure class="story-figure" data-reveal>
            <x-school-photo photo="school-team" class="split-photo" sizes="(max-width: 720px) 90vw, 45vw" />
            <figcaption class="home-motto">
                <span>Our Christian motto</span>
                <strong>With God I can</strong>
            </figcaption>
        </figure>
    </section>

    <section class="tinted">
        <div class="wrap section about-pillars">
            <div class="detail-panel">
                <span class="detail-icon"><x-heroicon-o-light-bulb aria-hidden="true" /></span>
                <h2>Our approach</h2>
                <p>{{ config('school-content.philosophy') }}</p>
            </div>
            <div class="detail-panel">
                <span class="detail-icon"><x-heroicon-o-user-group aria-hidden="true" /></span>
                <h2>Working with families</h2>
                <p>We see parents as a child’s first educators. Teachers keep families informed about pupils’ progress and involve them in speech days, academic days, sports days and visits. The school encourages ongoing communication between parents and staff.</p>
                <a class="text-link" href="{{ route('school-life', absolute: false) }}">Explore school life <span class="link-arrow" aria-hidden="true"></span></a>
            </div>
        </div>
    </section>

    <x-school-approach />
    <x-school-objectives />
    <x-visit-band />
@endsection
