@php
    use App\Support\Site;

    $school = config('site.name');
    $breadcrumbs = isset($page) ? Site::breadcrumbs($page) : [];
    $title = $page['seo_title'] ?? (($page['title'] ?? 'Page unavailable').' | '.$school);
    $description = $page['seo_description'] ?? $page['description'] ?? null;
    $shareImage = $page['share_image'] ?? [
        'url' => Site::url('/images/bagimu-social.jpg'),
        'alt' => 'The Bagimu Pre and Primary School crest',
        'width' => 1200,
        'height' => 630,
    ];
@endphp
<!doctype html>
<html lang="en-UG">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#3f1026">
    <title>{{ $title }}</title>
    <meta name="robots" content="{{ isset($page) && Site::isIndexable($page) ? 'index, follow' : 'noindex, nofollow' }}">
    @isset($page)
        <meta name="description" content="{{ $description }}">
        <link rel="canonical" href="{{ Site::url($page['path']) }}">
        <meta property="og:type" content="{{ $page['og_type'] ?? 'website' }}">
        <meta property="og:site_name" content="{{ $school }}">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:url" content="{{ Site::url($page['path']) }}">
        <meta property="og:locale" content="en_UG">
        <meta property="og:image" content="{{ $shareImage['url'] }}">
        <meta property="og:image:alt" content="{{ $shareImage['alt'] }}">
        @isset($shareImage['width'], $shareImage['height'])
            <meta property="og:image:width" content="{{ $shareImage['width'] }}">
            <meta property="og:image:height" content="{{ $shareImage['height'] }}">
        @endisset
        @isset($page['published_at'])
            <meta property="article:published_time" content="{{ $page['published_at'] }}">
        @endisset
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title }}">
        <meta name="twitter:description" content="{{ $description }}">
        <meta name="twitter:image" content="{{ $shareImage['url'] }}">
        <meta name="twitter:image:alt" content="{{ $shareImage['alt'] }}">
        <script type="application/ld+json">{!! Site::structuredData($page, $breadcrumbs) !!}</script>
    @endisset
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    <link rel="preload" as="font" href="{{ asset('fonts/nunito-latin-variable.woff2') }}" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('fonts/nunito.css') }}">
    <x-page-loader />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    @include('components.site-header')
    <main id="main" tabindex="-1">
        @yield('content')
    </main>
    @include('components.site-footer')
</body>
</html>
