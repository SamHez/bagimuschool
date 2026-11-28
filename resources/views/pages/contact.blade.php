@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="campus" lead="Speak to the school office about admissions, directions or arranging a visit.">
        <a class="button" href="tel:{{ \App\Support\Site::telephone() }}">Call the school <span class="link-arrow" aria-hidden="true"></span></a>
    </x-page-hero>

    <section class="wrap section split">
        <div class="measure">
            <h2>Find the school</h2>
            <address>{{ config('site.address') }}<br>{{ config('site.location') }}, Uganda</address>
            <a class="text-link" href="{{ config('site.map') }}">Find Bagimu on Google Maps <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
        <div class="detail-panel">
            <h3>School office</h3>
            <p>Call to ask about current classes and availability or to arrange a time to visit.</p>
            <a class="text-link" href="tel:{{ \App\Support\Site::telephone() }}">{{ \App\Support\Site::phone() }} <span class="link-arrow" aria-hidden="true"></span></a>
            @if (filled(\App\Support\Site::settings()?->email))
                <p><a class="text-link" href="mailto:{{ \App\Support\Site::settings()->email }}">Email the school</a></p>
            @endif
            @if (filled(\App\Support\Site::settings()?->whatsapp))
                <p><a class="text-link" href="https://wa.me/{{ ltrim(\App\Support\Site::settings()->whatsapp, '+') }}">Message on WhatsApp</a></p>
            @endif
        </div>
    </section>

    @if ($notice !== null)
        <section id="enquiry" class="wrap section form-layout contact-form">
            <form class="detail-panel workflow-form" method="post" action="{{ route('contact.submit', absolute: false) }}">
                @csrf
                <input type="hidden" name="submission_token" value="{{ $token }}">
                <h2>Send an enquiry</h2>
                <x-workflow-errors />
                <div class="form-field">
                    <label for="enquiry_type">What can we help with?</label>
                    <select id="enquiry_type" name="enquiry_type" required @error('enquiry_type') aria-invalid="true" aria-describedby="enquiry-type-error" @enderror>
                        <option value="general" @selected(old('enquiry_type') === 'general')>General enquiry</option>
                        <option value="visit" @selected(old('enquiry_type', request()->query('visit') === '1' ? 'visit' : null) === 'visit')>Arrange a visit</option>
                    </select>
                    @error('enquiry_type')<p class="field-error" id="enquiry-type-error">{{ $message }}</p>@enderror
                </div>
                <x-workflow-field name="name" label="Full name" autocomplete="name" :max="120" required />
                <div class="form-row">
                    <x-workflow-field name="phone" label="Phone" type="tel" autocomplete="tel" :max="30" required />
                    <x-workflow-field name="email" label="Email (optional)" type="email" autocomplete="email" :max="254" />
                </div>
                <x-workflow-field name="message" label="Message" type="textarea" :max="2000" required />
                <x-workflow-notice :notice="$notice" />
                <div><button type="submit" class="button">Send enquiry <span class="link-arrow" aria-hidden="true"></span></button></div>
            </form>
        </section>
    @endif
@endsection
