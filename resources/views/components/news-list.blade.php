@props(['articles'])

<div class="listing">
    @foreach ($articles as $slug => $article)
        <article class="listing-item">
            <time datetime="{{ $article['date'] }}">{{ \Illuminate\Support\Carbon::parse($article['date'])->format('j F Y') }}</time>
            <div>
                <h3><a href="{{ route('news.show', ['slug' => $slug], absolute: false) }}">{{ $article['title'] }}</a></h3>
                <p>{{ $article['description'] }}</p>
            </div>
        </article>
    @endforeach
</div>
