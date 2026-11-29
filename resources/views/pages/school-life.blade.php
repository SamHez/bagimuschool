@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="classroom" lead="Children, teachers and parents all play a part in the life of the school.">
        <a class="button" href="#gallery">View the gallery <span class="link-arrow" aria-hidden="true"></span></a>
    </x-page-hero>

    <section class="wrap section school-life-gallery" id="gallery" aria-labelledby="school-gallery-title">
        <div class="section-heading">
            <div>
                <p class="kicker">School gallery</p>
                <h2 id="school-gallery-title">Explore Bagimu school life</h2>
            </div>
        </div>
        @forelse (\App\Support\Site::albums() as $slug => $album)
            <section class="school-gallery-album" id="album-{{ $slug }}" aria-labelledby="title-{{ $slug }}">
                <h3 id="title-{{ $slug }}">{{ $album['title'] }}</h3>
                <p>{{ $album['description'] }}</p>
                <div class="gallery-grid" data-gallery-group>
                    @if (isset($album['media']))
                        @foreach ($album['media'] as $index => $image)
                            <x-gallery-link :source="route('gallery.image', ['slug' => $slug, 'index' => $index], absolute: false)" :alt="$image['alt']" />
                        @endforeach
                    @else
                        @foreach ($album['photos'] as $photo)
                            <x-gallery-link :photo="$photo" sizes="(max-width: 620px) 46vw, 33vw" />
                        @endforeach
                    @endif
                </div>
            </section>
        @empty
            <p>School photos will appear here when an album is published.</p>
        @endforelse
    </section>

    <section class="wrap section split">
        <div class="measure">
            <h2>Growing together</h2>
            <p>Children practise sharing, taking turns and working together in everyday school activities. Teachers encourage curiosity, respect and a growing sense of responsibility.</p>
        </div>
        <div class="detail-panel">
            <h3>Families in school life</h3>
            <p>Bagimu’s school community includes families. Parents take part in activities such as speech days, sports days, academic days and visiting days.</p>
        </div>
    </section>

    <section class="tinted" id="pupil-leadership">
        <div class="wrap section split">
            <div class="measure">
                <h2>Pupil leadership</h2>
                <p>Bagimu’s school life includes prefects and opportunities for children to practise responsibility, respect and cooperation. Ask the school office for information about the current prefect team.</p>
            </div>
            <x-school-photo photo="classmates" class="split-photo" />
        </div>
    </section>

    <x-visit-band />
    <x-gallery-lightbox />
@endsection
