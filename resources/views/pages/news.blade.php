@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" lead="Updates and announcements from Bagimu Pre and Primary School." />

    <section class="wrap section">
        <h2>Latest updates</h2>
        @if (config('site.articles') === [])
            <p class="lead">There are no news updates available at the moment.</p>
        @else
            <x-news-list :articles="config('site.articles')" />
        @endif
    </section>
@endsection
