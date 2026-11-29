@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" lead="Your details have been sent to the school office." />

    <section class="wrap section form-layout">
        @if (($receipt['kind'] ?? null) === \App\Enums\SubmissionKind::Admission->value)
            <x-admission-progress :current="3" />
        @endif
        <div class="detail-panel measure">
            <h2>Your reference</h2>
            <p class="receipt-reference">{{ $receipt['reference'] }}</p>
            <p>Keep this reference if you need to follow up with the school.</p>
            @if (($receipt['kind'] ?? null) === \App\Enums\SubmissionKind::Admission->value)
                <p>The school will confirm whether a place is available after reviewing the application.</p>
            @endif
            <a class="button" href="{{ route('contact', absolute: false) }}">Contact Bagimu <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
    </section>
@endsection
