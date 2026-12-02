@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" kicker="News and Events" />

    <div class="wrap section article-layout">
        <article class="article-body">
            <a class="text-link article-back" href="{{ route('news', absolute: false) }}"><span class="link-arrow arrow-prev" aria-hidden="true"></span> All News and Events</a>
            <div class="article-meta">
                <x-heroicon-o-calendar-days aria-hidden="true" />
                <time datetime="{{ $article->published_at->toAtomString() }}">{{ $article->published_at->timezone(config('workflows.timezone'))->format('j F Y') }}</time>
            </div>
            @if ($article->event_at)
                <div class="article-event">
                    <strong>Event date</strong>
                    <time datetime="{{ $article->event_at->toAtomString() }}">{{ $article->event_at->timezone(config('workflows.timezone'))->format('j F Y, g:i a') }} EAT</time>
                </div>
            @endif
            <x-article-cover :article="$article" class="article-cover" sizes="(max-width: 760px) 90vw, 690px" />
            @foreach (preg_split('/\R\s*\R/', trim($article->body)) as $paragraph)
                <p class="pre-line">{{ $paragraph }}</p>
            @endforeach
        </article>

        <aside class="article-aside detail-panel">
            <span class="detail-icon"><x-heroicon-o-newspaper aria-hidden="true" /></span>
            <h2>Stay up to date</h2>
            <p>Find the latest school announcements and upcoming events at Bagimu.</p>
            <a class="text-link" href="{{ route('news', absolute: false) }}">Browse school updates <span class="link-arrow" aria-hidden="true"></span></a>
        </aside>
    </div>
@endsection
