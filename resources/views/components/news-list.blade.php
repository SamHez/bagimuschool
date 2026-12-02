@props(['articles'])

<div class="editorial-grid">
    @foreach ($articles as $article)
        @php($url = route('news.show', ['slug' => $article->slug], absolute: false))
        <article class="editorial-card">
            <x-article-cover :article="$article" class="editorial-cover" sizes="(max-width: 620px) 92vw, (max-width: 900px) 45vw, (max-width: 1260px) 30vw, 385px" />
            <div class="editorial-copy">
                @php($date = ($article->event_at ?? $article->published_at)->timezone(config('workflows.timezone')))
                <div class="editorial-date">
                    <x-heroicon-o-calendar-days aria-hidden="true" />
                    @if ($article->event_at)<strong>Event</strong>@endif
                    <time datetime="{{ $date->toAtomString() }}">{{ $date->format($article->event_at ? 'j F Y, g:i a' : 'j F Y') }}@if ($article->event_at) EAT @endif</time>
                </div>
                <h3><a href="{{ $url }}">{{ $article->title }} <span class="link-arrow" aria-hidden="true"></span></a></h3>
                <p>{{ $article->description }}</p>
            </div>
        </article>
    @endforeach
</div>
