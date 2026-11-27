@props([
    'photo' => 'campus',
    'class' => '',
    'sizes' => '(max-width: 720px) 90vw, 52vw',
    'priority' => false,
])

@php
    $photo = \App\Support\Site::canShowPupilPhotos() ? $photo : 'campus';
    $image = config("site.photos.$photo");
    $source = fn (int $width) => $photo === 'campus'
        ? asset("images/campus-$width.webp")
        : route('school.photo', ['photo' => $photo, 'width' => $width], absolute: false);
@endphp
<img @if($class) class="{{ $class }}" @endif src="{{ $source(960) }}" srcset="{{ $source(480) }} 480w, {{ $source(960) }} 960w"
    sizes="{{ $sizes }}" width="960" height="{{ $image['height'] }}" alt="{{ $image['alt'] }}"
    @if($priority) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
