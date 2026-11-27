@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" kicker="Careers at Bagimu">
        <a class="button" href="{{ route('careers.apply', ['slug' => request()->route('slug')], absolute: false) }}">How to apply <span aria-hidden="true">↗</span></a>
    </x-page-hero>

    <article class="wrap section prose">
        <h2>About this role</h2>
        @foreach ($page['paragraphs'] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
        <a class="text-link" href="{{ route('careers', absolute: false) }}">← All vacancies</a>
    </article>
@endsection
