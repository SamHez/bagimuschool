@props([
    'photo' => 'campus',
    'class' => '',
    'sizes' => '(max-width: 720px) 90vw, 52vw',
    'priority' => false,
])

@php
    $photo = \App\Support\Site::canShowPupilPhotos() ? $photo : 'campus';
    $image = config("site.photos.$photo");
    $widths = [480, 960, ...($image['additional_widths'] ?? [])];
    sort($widths);
    $source = fn (int $width) => $photo === 'campus'
        ? asset("images/campus-$width.webp")
        : route('school.photo', ['photo' => $photo, 'width' => $width], absolute: false);
    $srcset = implode(', ', array_map(fn (int $width) => $source($width).' '.$width.'w', $widths));
@endphp
<img @if($class) class="{{ $class }}" @endif src="{{ $source(960) }}" srcset="{{ $srcset }}"
    sizes="{{ $sizes }}" width="960" height="{{ $image['height'] }}" alt="{{ $image['alt'] }}"
    @if($priority) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
