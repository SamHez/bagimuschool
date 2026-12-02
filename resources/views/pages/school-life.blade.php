@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="outdoor-visit" lead="Children, teachers and parents all play a part in the life of the school." />

    <section class="wrap section school-life-gallery" id="gallery" aria-label="School photos" data-gallery-grid>
        @if ($albums = \App\Support\Site::albums())
            <div class="gallery-grid" id="school-gallery-photos" data-gallery-group>
                @foreach ($albums as $slug => $album)
                    @if (isset($album['media']))
                        @foreach ($album['media'] as $index => $image)
                            <x-gallery-link :id="$loop->first ? 'album-'.$slug : null" :source="route('gallery.image', ['slug' => $slug, 'index' => $index], absolute: false)" :alt="$image['alt']" />
                        @endforeach
                    @else
                        @foreach ($album['photos'] as $photo)
                            <x-gallery-link :id="$loop->first ? 'album-'.$slug : null" :photo="$photo" sizes="(max-width: 620px) 46vw, 33vw" />
                        @endforeach
                    @endif
                @endforeach
            </div>
            <button class="button gallery-more" type="button" data-gallery-more aria-controls="school-gallery-photos" hidden>Load more photos <x-heroicon-o-plus aria-hidden="true" /></button>
        @else
            <p>School photos will appear here when an album is published.</p>
        @endif
    </section>

    <section class="tinted" aria-labelledby="school-community-title">
        <div class="wrap section split school-community">
            <figure class="story-figure">
                <x-school-photo photo="school-procession" class="split-photo" />
            </figure>
            <div>
                <h2 id="school-community-title">Growing together</h2>
                <p>Children practise sharing, taking turns and working together in everyday school activities. Teachers encourage curiosity, respect and a growing sense of responsibility.</p>
                <div class="community-details">
                    <div>
                        <span class="detail-icon"><x-heroicon-o-user-group aria-hidden="true" /></span>
                        <h3>Families in school life</h3>
                        <p>Parents take part in speech days, sports days, academic days and visiting days.</p>
                    </div>
                    <div id="pupil-leadership">
                        <span class="detail-icon"><x-heroicon-o-star aria-hidden="true" /></span>
                        <h3>Pupil leadership</h3>
                        <p>Prefects and other pupils have opportunities to practise responsibility, respect and cooperation. Ask the school office about the current prefect team.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wrap section split school-community school-life-outdoors" aria-labelledby="school-outdoors-title">
        <div class="measure">
            <h2 id="school-outdoors-title">Beyond the classroom</h2>
            <p>Outdoor games give pupils room to move, take turns and cheer each other on. On school outings, children get to explore unfamiliar places together and share what they notice.</p>
            <a class="text-link" href="#gallery">Browse school photos <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
        <x-school-photo photo="outdoor-games" class="split-photo" />
    </section>

    <section class="wrap section" aria-labelledby="school-life-news-title">
        <div class="section-heading">
            <h2 id="school-life-news-title">Latest news and updates</h2>
            <a class="text-link" href="{{ route('news', absolute: false) }}">All News and Events <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
        @if ($articles->isNotEmpty())
            <x-news-list :articles="$articles" />
        @else
            <p>School announcements and events will appear here when published.</p>
        @endif
    </section>

    <x-visit-band />
    <x-gallery-lightbox />
@endsection
