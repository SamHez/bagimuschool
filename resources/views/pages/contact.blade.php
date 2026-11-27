@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="campus" lead="Speak to the school office about admissions, directions or arranging a visit.">
        <a class="button" href="tel:{{ config('site.telephone_uri') }}">Call the school <span aria-hidden="true">↗</span></a>
    </x-page-hero>

    <section class="wrap section split">
        <div class="measure">
            <h2>Find the school</h2>
            <address>{{ config('site.address') }}<br>{{ config('site.location') }}, Uganda</address>
            <a class="text-link" href="{{ config('site.map') }}">Find Bagimu on Google Maps <span aria-hidden="true">↗</span></a>
        </div>
        <div class="detail-panel">
            <h3>School office</h3>
            <p>Call to ask about current classes and availability or to arrange a time to visit.</p>
            <a class="text-link" href="tel:{{ config('site.telephone_uri') }}">{{ config('site.phone') }} <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
