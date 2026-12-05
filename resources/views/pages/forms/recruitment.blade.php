@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" />

    <section class="wrap section form-layout">
        @if ($notice === null)
            <div class="detail-panel measure">
                <h2>Online applications are currently unavailable</h2>
                <p>Contact the school for guidance on applying.</p>
                <a class="button" href="{{ route('contact', absolute: false) }}">Contact Bagimu <span class="link-arrow" aria-hidden="true"></span></a>
            </div>
        @else
            <form class="detail-panel workflow-form" method="post" enctype="multipart/form-data" action="{{ route('careers.submit', ['slug' => $vacancy->slug], absolute: false) }}">
                @csrf
                <input type="hidden" name="submission_token" value="{{ $token }}">
                <x-workflow-errors />
                <x-workflow-field name="name" label="Full name" autocomplete="name" :max="120" required />
                <div class="form-row">
                    <x-workflow-field name="phone" label="Phone" type="tel" autocomplete="tel" :max="30" required />
                    <x-workflow-field name="email" label="Email" type="email" autocomplete="email" :max="254" required />
                </div>
                <x-submission-profile-fields :kind="\App\Enums\SubmissionKind::Recruitment" />
                <x-workflow-field name="cv" label="CV (PDF, up to 5 MB)" type="file" accept="application/pdf,.pdf" required />
                <x-workflow-notice :notice="$notice" />
                <x-turnstile action="recruitment" />
                <div><button type="submit" class="button">Send application <span class="link-arrow" aria-hidden="true"></span></button></div>
            </form>
        @endif
    </section>
@endsection
