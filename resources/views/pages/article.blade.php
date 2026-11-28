@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" :kicker="$article->published_at->timezone(config('workflows.timezone'))->format('j F Y')" />

    <article class="wrap section prose">
        <p class="pre-line">{{ $article->body }}</p>
        <a class="text-link" href="{{ route('news', absolute: false) }}">← All school news</a>
    </article>
@endsection
