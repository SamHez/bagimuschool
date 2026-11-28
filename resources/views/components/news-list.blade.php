@props(['articles'])

<div class="listing">
    @foreach ($articles as $article)
        <article class="listing-item">
            <time datetime="{{ $article->published_at->toAtomString() }}">{{ $article->published_at->timezone(config('workflows.timezone'))->format('j F Y') }}</time>
            <div>
                <h3><a href="{{ route('news.show', ['slug' => $article->slug], absolute: false) }}">{{ $article->title }}</a></h3>
                <p>{{ $article->description }}</p>
            </div>
        </article>
    @endforeach
</div>
