@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" lead="Your details have been sent to the school office." />

    <section class="wrap section form-layout">
        <div class="detail-panel measure">
            <h2>Your reference</h2>
            <p class="receipt-reference">{{ $receipt['reference'] }}</p>
            <p>Keep this reference if you need to follow up with the school.</p>
            <a class="button" href="{{ route('contact', absolute: false) }}">Contact Bagimu <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
    </section>
@endsection
