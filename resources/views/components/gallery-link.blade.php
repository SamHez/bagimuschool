@props(['photo' => null, 'source' => null, 'alt' => '', 'sizes' => '33vw'])

<a {{ $attributes->filter(fn ($value) => $value !== null) }} class="gallery-image-link" data-gallery-image href="{{ $source ?? route('school.photo', ['photo' => $photo, 'width' => 960], absolute: false) }}">
    @if ($source)
        <img class="gallery-photo" src="{{ $source }}" alt="{{ $alt }}" loading="lazy" decoding="async">
    @else
        <x-school-photo :photo="$photo" class="gallery-photo" :sizes="$sizes" />
    @endif
    <span class="gallery-expand" aria-hidden="true"><x-heroicon-o-arrows-pointing-out /></span>
</a>
