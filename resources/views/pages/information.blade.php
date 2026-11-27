@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" />

    <section class="wrap section">
        <div class="detail-panel measure">
            @if ($name === 'privacy')
                <h2>Privacy enquiries</h2>
                <p>Contact the school office with questions about how the school handles personal information.</p>
            @else
                <h2>Online applications are currently unavailable</h2>
                <p>Please contact the school office for guidance.</p>
            @endif
            <a class="button" href="{{ route('contact', absolute: false) }}">Contact Bagimu <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
