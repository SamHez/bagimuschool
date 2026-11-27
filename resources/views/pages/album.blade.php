@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" />

    <section class="wrap section gallery-grid" aria-label="Album photographs">
        @foreach ($page['photos'] as $photo)
            <x-school-photo :photo="$photo" class="gallery-photo" sizes="(max-width: 620px) 90vw, 45vw" />
        @endforeach
    </section>
@endsection
