@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" />

    <section class="wrap section gallery-grid" aria-label="Album photographs">
        @if (isset($page['media']))
            @foreach ($page['media'] as $index => $image)
                <img class="gallery-photo" src="{{ route('gallery.image', ['slug' => $slug, 'index' => $index], absolute: false) }}" alt="{{ $image['alt'] }}" loading="lazy" decoding="async">
            @endforeach
        @else
            @foreach ($page['photos'] as $photo)
                <x-school-photo :photo="$photo" class="gallery-photo" sizes="(max-width: 620px) 90vw, 45vw" />
            @endforeach
        @endif
    </section>
@endsection
