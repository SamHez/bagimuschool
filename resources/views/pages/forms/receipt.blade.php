@extends('layouts.site')

@section('content')
    @php($isAdmission = ($receipt['kind'] ?? null) === \App\Enums\SubmissionKind::Admission->value)
    @unless ($isAdmission)
        <x-page-hero :page="$page" lead="Your details have been sent to the school office." />
    @endunless

    <section class="wrap section form-layout">
        @if ($isAdmission)
            <x-admission-progress :current="3" />
        @endif
        <div class="detail-panel measure">
            @if ($isAdmission)
                <h1 class="admissions-title">{{ $page['title'] }}</h1>
            @endif
            <h2>Your reference</h2>
            <p class="receipt-reference">{{ $receipt['reference'] }}</p>
            <p>Keep this reference if you need to follow up with the school.</p>
            @if ($isAdmission)
                <p>The school will confirm whether a place is available after reviewing the application.</p>
            @endif
            <a class="button" href="{{ route('contact', absolute: false) }}">Contact Bagimu <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
    </section>
@endsection
