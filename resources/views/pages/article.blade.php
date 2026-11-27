@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" :kicker="\Illuminate\Support\Carbon::parse($page['date'])->format('j F Y')" />

    <article class="wrap section prose">
        @foreach ($page['paragraphs'] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
        <a class="text-link" href="{{ route('news', absolute: false) }}">← All school news</a>
    </article>
@endsection
