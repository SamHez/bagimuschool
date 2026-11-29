<header class="site-header{{ isset($page) && ($page['header_over_hero'] ?? true) ? ' site-header-over-hero' : '' }}" id="top" data-site-header>
    <div class="utility">
        <div class="wrap utility-inner">
            <div class="utility-contact">
                <a href="tel:{{ \App\Support\Site::telephone() }}">{{ \App\Support\Site::phone() }}</a>
                <a class="utility-email" href="mailto:{{ \App\Support\Site::email() }}">{{ \App\Support\Site::email() }}</a>
            </div>
            <div class="utility-links">
                <a href="{{ route('careers', absolute: false) }}">Careers</a>
                <a href="{{ route('admissions', absolute: false) }}">Admissions</a>
            </div>
        </div>
    </div>
    <div class="site-nav-bar">
        <div class="wrap header-inner">
            <a class="brand" href="{{ route('home', absolute: false) }}">
                <img src="{{ asset('images/bagimu-crest.png') }}" width="53" height="58" alt="">
                <span><strong>Bagimu</strong><small>Pre and Primary School</small></span>
            </a>
            <button type="button" class="nav-toggle" aria-controls="primary-navigation" aria-expanded="false" aria-label="Navigation menu" data-nav-toggle>
                <span class="menu-mark" aria-hidden="true"></span>
            </button>
            <nav id="primary-navigation" class="primary-nav" aria-label="Primary navigation">
                @foreach (config('site.navigation') as $route => $label)
                    @php
                        $current = request()->routeIs($route);
                        $section = $current || ($route !== 'home' && in_array(config("site.pages.$route.path"), array_column($breadcrumbs, 'path'), true));
                    @endphp
                    @if ($route === 'learning')
                        <details class="nav-dropdown" data-nav-dropdown>
                            <summary @class(['is-current' => $section])>{{ $label }} <x-heroicon-o-chevron-down aria-hidden="true" /></summary>
                            <div class="nav-dropdown-links">
                                @foreach (['learning' => 'Academics overview', 'early-years' => 'Early Years', 'primary' => 'Primary'] as $academicRoute => $academicLabel)
                                    <a href="{{ route($academicRoute, absolute: false) }}" @if (request()->routeIs($academicRoute)) aria-current="page" @endif>{{ $academicLabel }}</a>
                                @endforeach
                            </div>
                        </details>
                    @else
                        <a href="{{ route($route, absolute: false) }}" @if($section) class="is-current" @endif @if($current) aria-current="page" @endif>{{ $label }}</a>
                    @endif
                @endforeach
                <a class="mobile-careers" href="{{ route('careers', absolute: false) }}" @if(request()->routeIs('careers')) aria-current="page" @endif>Careers</a>
                <a class="mobile-careers" href="mailto:{{ \App\Support\Site::email() }}">Email Bagimu</a>
            </nav>
            <a class="button header-action" href="{{ route('admissions', absolute: false) }}">Apply for admission <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
    </div>
</header>
