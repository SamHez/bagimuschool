@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="campus" lead="A closer look at the places and everyday moments that make up life at Bagimu." />

    <section class="wrap section">
        @forelse (\App\Support\Site::albums() as $slug => $album)
            @if ($loop->first)
                <div class="gallery-grid">
            @endif
            <article class="programme-card">
                <a href="{{ route('gallery.show', ['slug' => $slug], absolute: false) }}">
                    @if (isset($album['media'][0]))
                        <img src="{{ route('gallery.image', ['slug' => $slug, 'index' => 0], absolute: false) }}" alt="{{ $album['media'][0]['alt'] }}" loading="lazy" decoding="async">
                    @else
                        <x-school-photo :photo="$album['cover']" />
                    @endif
                    <div class="programme-copy">
                        <div><h2>{{ $album['title'] }}</h2><p>{{ $album['description'] }}</p></div>
                        <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
                    </div>
                </a>
            </article>
            @if ($loop->last)
                </div>
            @endif
        @empty
            <div class="detail-panel measure">
                <h2>No albums available</h2>
                <p>Learn about classroom activities and how families take part in life at Bagimu.</p>
                <a class="text-link" href="{{ route('school-life', absolute: false) }}">Explore school life <span class="link-arrow" aria-hidden="true"></span></a>
            </div>
        @endforelse
    </section>
@endsection
