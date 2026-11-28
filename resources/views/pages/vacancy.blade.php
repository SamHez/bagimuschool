@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" kicker="Careers at Bagimu">
        @if ($canApply)
            <a class="button" href="{{ route('careers.apply', ['slug' => $vacancy->slug], absolute: false) }}">Apply for this role <span class="link-arrow" aria-hidden="true"></span></a>
        @else
            <a class="button" href="{{ route('contact', absolute: false) }}">Contact the school <span class="link-arrow" aria-hidden="true"></span></a>
        @endif
    </x-page-hero>

    <article class="wrap section prose vacancy-details">
        <div class="detail-panel">
            <dl class="review-list">
                <dt>Location</dt><dd>{{ $vacancy->location }}</dd>
                <dt>Employment</dt><dd>{{ $vacancy->employment_type }}</dd>
                <dt>Application deadline</dt><dd>{{ $vacancy->closes_at->timezone(config('workflows.timezone'))->format('j F Y, g:i a') }} EAT</dd>
            </dl>
        </div>
        <h2>About this role</h2>
        <p class="pre-line">{{ $vacancy->duties }}</p>
        <h2>Requirements</h2>
        <p class="pre-line">{{ $vacancy->requirements }}</p>
        <a class="text-link" href="{{ route('careers', absolute: false) }}">← All vacancies</a>
    </article>
@endsection
