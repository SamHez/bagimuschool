@props(['articles'])

<div class="listing">
    @foreach ($articles as $article)
        <article class="listing-item">
            @if ($article->event_at)
                <div class="news-event-date"><strong>Event</strong><time datetime="{{ $article->event_at->toAtomString() }}">{{ $article->event_at->timezone(config('workflows.timezone'))->format('j F Y, g:i a') }} EAT</time></div>
            @else
            <time datetime="{{ $article->published_at->toAtomString() }}">{{ $article->published_at->timezone(config('workflows.timezone'))->format('j F Y') }}</time>
            @endif
            <div>
                <h3><a href="{{ route('news.show', ['slug' => $article->slug], absolute: false) }}">{{ $article->title }}</a></h3>
                <p>{{ $article->description }}</p>
            </div>
        </article>
    @endforeach
</div>
