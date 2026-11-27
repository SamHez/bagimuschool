@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="admissions" lead="Find out about places, school requirements and visiting Bagimu.">
        <a class="button" href="tel:{{ config('site.telephone_uri') }}">Call the school office <span aria-hidden="true">↗</span></a>
        <a class="text-link" href="{{ route('contact', absolute: false) }}">Plan a visit <span aria-hidden="true">→</span></a>
    </x-page-hero>

    <section class="wrap section split admissions-info">
        <div class="measure">
            <h2>How to get started</h2>
            <ol class="steps">
                <li><strong>Ask about a place.</strong><p>Tell the office which class you are interested in and when you would like your child to start.</p></li>
                <li><strong>Confirm the current requirements.</strong><p>Ask about fees, documents and any items your child will need.</p></li>
                <li><strong>Arrange a visit.</strong><p>Contact the office for directions and a suitable time to come to the school.</p></li>
            </ol>
        </div>
        <aside class="detail-panel">
            <h3>Online applications</h3>
            <p>Online applications are currently unavailable. Please contact the school office to ask about current availability and how to apply.</p>
            <a class="text-link" href="tel:{{ config('site.telephone_uri') }}">{{ config('site.phone') }} <span aria-hidden="true">↗</span></a>
        </aside>
    </section>
@endsection
