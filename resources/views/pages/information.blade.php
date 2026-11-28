@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" />

    <section class="wrap section">
        <div class="detail-panel measure">
            @if ($notice = \App\Support\Site::approvedPrivacyNotice())
                <h2>Privacy notice</h2>
                <p class="pre-line">{{ $notice }}</p>
            @else
                <h2>Privacy enquiries</h2>
                <p>Contact the school office with questions about how the school handles personal information.</p>
            @endif
            <a class="button" href="{{ route('contact', absolute: false) }}">Contact Bagimu <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
    </section>
@endsection
