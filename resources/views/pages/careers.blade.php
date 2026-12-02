@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="campus" lead="Find teaching opportunities at our early years and primary school in Wakiso." />

    <section class="wrap section careers-list" id="vacancies" aria-label="Open roles">
        @if ($vacancies->isEmpty())
            <div class="detail-panel measure vacancy-empty">
                <span class="detail-icon"><x-heroicon-o-briefcase aria-hidden="true" /></span>
                <h2>No vacancies listed</h2>
                <p>There are no current vacancies advertised on this website.</p>
            </div>
        @else
            <div class="vacancy-grid">
                @foreach ($vacancies as $vacancy)
                    @php($deadline = $vacancy->closes_at->timezone(config('workflows.timezone')))
                    <article class="vacancy-card">
                        <span class="detail-icon"><x-heroicon-o-briefcase aria-hidden="true" /></span>
                        <h2>{{ $vacancy->title }}</h2>
                        <p>{{ $vacancy->description }}</p>
                        <ul class="vacancy-facts">
                            <li><x-heroicon-o-map-pin aria-hidden="true" /> {{ $vacancy->location }}</li>
                            <li><x-heroicon-o-clock aria-hidden="true" /> {{ $vacancy->employment_type }}</li>
                            <li><x-heroicon-o-calendar-days aria-hidden="true" /> <span><strong>Apply by</strong> <time datetime="{{ $deadline->toAtomString() }}">{{ $deadline->format('j F Y, g:i a') }} EAT</time></span></li>
                        </ul>
                        <a class="text-link" href="{{ route('careers.show', ['slug' => $vacancy->slug], absolute: false) }}" aria-label="View role: {{ $vacancy->title }}">View role <span class="link-arrow" aria-hidden="true"></span></a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
