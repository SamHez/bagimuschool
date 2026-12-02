@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" kicker="Careers at Bagimu" />

    <div class="wrap section vacancy-layout">
        <article class="detail-panel vacancy-description">
            <a class="text-link" href="{{ route('careers', absolute: false) }}"><span class="link-arrow arrow-prev" aria-hidden="true"></span> All vacancies</a>
            <h2><x-heroicon-o-briefcase aria-hidden="true" /> About this role</h2>
            <p class="pre-line">{{ $vacancy->duties }}</p>
            <h2><x-heroicon-o-clipboard-document-check aria-hidden="true" /> Requirements</h2>
            <p class="pre-line">{{ $vacancy->requirements }}</p>
        </article>
        <aside class="detail-panel vacancy-summary">
            <h2>Role details</h2>
            <dl class="vacancy-facts">
                <div>
                    <dt><x-heroicon-o-map-pin aria-hidden="true" /> Location</dt>
                    <dd>{{ $vacancy->location }}</dd>
                </div>
                <div>
                    <dt><x-heroicon-o-clock aria-hidden="true" /> Employment</dt>
                    <dd>{{ $vacancy->employment_type }}</dd>
                </div>
                <div>
                    <dt><x-heroicon-o-calendar-days aria-hidden="true" /> Application deadline</dt>
                    <dd><time datetime="{{ $vacancy->closes_at->toAtomString() }}">{{ $vacancy->closes_at->timezone(config('workflows.timezone'))->format('j F Y, g:i a') }} EAT</time></dd>
                </div>
            </dl>
            @if ($canApply)
                <a class="button" href="{{ route('careers.apply', ['slug' => $vacancy->slug], absolute: false) }}">Apply for this role <span class="link-arrow" aria-hidden="true"></span></a>
            @else
                <a class="button" href="{{ route('contact', absolute: false) }}">Contact the school <span class="link-arrow" aria-hidden="true"></span></a>
            @endif
        </aside>
    </div>
@endsection
