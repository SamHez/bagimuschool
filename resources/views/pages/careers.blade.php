@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="campus" lead="Find teaching opportunities at our early years and primary school in Wakiso.">
        <a class="button" href="#vacancies">View vacancies <span aria-hidden="true">↓</span></a>
    </x-page-hero>

    <section class="wrap section" id="vacancies">
        <h2>Current vacancies</h2>
        @if ($vacancies->isEmpty())
            <div class="detail-panel measure vacancy-empty">
                <h3>No vacancies listed</h3>
                <p>There are no current vacancies advertised on this website.</p>
            </div>
        @else
            <div class="listing">
                @foreach ($vacancies as $vacancy)
                    <article class="listing-item">
                        <div>
                            <h3><a href="{{ route('careers.show', ['slug' => $vacancy->slug], absolute: false) }}">{{ $vacancy['title'] }}</a></h3>
                            <p>{{ $vacancy->description }}</p>
                            <p>{{ $vacancy->location }} · {{ $vacancy->employment_type }}</p>
                            <p>Apply by {{ $vacancy->closes_at->timezone(config('workflows.timezone'))->format('j F Y, g:i a') }} EAT</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
