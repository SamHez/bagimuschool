@props(['article', 'class', 'sizes'])

@if ($article->hasPublicImage())
    <img src="{{ route('news.image', ['slug' => $article->slug], absolute: false) }}" class="{{ $class }}" alt="{{ $article->image_alt }}" loading="lazy" decoding="async">
@else
    <x-school-photo photo="campus" :class="$class" :sizes="$sizes" />
@endif
