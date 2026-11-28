<header class="site-header{{ request()->routeIs('home') ? ' site-header-home' : '' }}">
    <div class="utility">
        <div class="wrap utility-inner">
            <a class="mobile-home" href="{{ route('home', absolute: false) }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <div class="utility-contact">
                <a href="{{ route('contact', absolute: false) }}">{{ config('site.location') }}</a>
                <a class="utility-phone" href="tel:{{ \App\Support\Site::telephone() }}">{{ \App\Support\Site::phone() }}</a>
            </div>
            <div class="utility-links">
                <a class="utility-news" href="{{ route('news', absolute: false) }}">News</a>
                <a href="{{ route('careers', absolute: false) }}">Careers</a>
            </div>
        </div>
    </div>
    <div class="wrap header-inner">
        <a class="brand" href="{{ route('home', absolute: false) }}">
            <img src="{{ asset('images/bagimu-crest.png') }}" width="53" height="58" alt="">
            <span><strong>Bagimu</strong><small>Pre and Primary School</small></span>
        </a>
        <button type="button" class="nav-toggle" aria-controls="primary-navigation" aria-expanded="false" data-nav-toggle hidden>
            Menu <span class="menu-mark" aria-hidden="true"></span>
        </button>
        <nav id="primary-navigation" class="primary-nav" aria-label="Primary navigation">
            @foreach (config('site.navigation') as $route => $label)
                @php
                    $current = request()->routeIs($route);
                    $section = $current || ($route !== 'home' && in_array(config("site.pages.$route.path"), array_column($breadcrumbs, 'path'), true));
                @endphp
                <a href="{{ route($route, absolute: false) }}" @if($section) class="is-current" @endif @if($current) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a class="mobile-careers" href="{{ route('careers', absolute: false) }}" @if(request()->routeIs('careers')) aria-current="page" @endif>Careers</a>
        </nav>
        <a class="button header-action" href="{{ route('admissions', absolute: false) }}">Apply for admission <span class="link-arrow" aria-hidden="true"></span></a>
    </div>
</header>
