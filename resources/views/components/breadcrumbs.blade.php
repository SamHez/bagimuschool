@props(['page'])

<nav class="wrap breadcrumbs" aria-label="Breadcrumb">
    <ol>
        @foreach (\App\Support\Site::breadcrumbs($page) as $crumb)
            <li>
                @if ($loop->last)
                    <span aria-current="page">{{ $crumb['title'] }}</span>
                @else
                    <a href="{{ $crumb['path'] }}">{{ $crumb['title'] }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
