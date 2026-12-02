@props(['article', 'class', 'sizes'])

@if ($article->hasPublicImage())
    <img src="{{ route('news.image', ['slug' => $article->slug], absolute: false) }}" class="{{ $class }}" alt="{{ $article->image_alt }}" loading="lazy" decoding="async">
@else
    <x-school-photo :photo="config('school-content.news_covers')[$article->slug] ?? 'campus'" :class="$class" :sizes="$sizes" />
@endif
