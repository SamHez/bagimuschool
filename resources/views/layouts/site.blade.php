@php
    use App\Support\Site;

    $school = config('site.name');
    $breadcrumbs = isset($page) ? Site::breadcrumbs($page) : [];
    $title = $page['seo_title'] ?? (($page['title'] ?? 'Page unavailable').' | '.$school);
    $shareImage = Site::url('/images/bagimu-social.jpg');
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
        <meta name="description" content="{{ $page['description'] }}">
        <link rel="canonical" href="{{ Site::url($page['path']) }}">
        <meta property="og:type" content="{{ $page['og_type'] ?? 'website' }}">
        <meta property="og:site_name" content="{{ $school }}">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $page['description'] }}">
        <meta property="og:url" content="{{ Site::url($page['path']) }}">
        <meta property="og:image" content="{{ $shareImage }}">
        <meta property="og:image:alt" content="The Bagimu Pre and Primary School crest">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta name="twitter:card" content="summary_large_image">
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
