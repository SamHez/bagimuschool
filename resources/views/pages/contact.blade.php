@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="campus" lead="Speak to the school office about admissions, directions or arranging a visit.">
        <a class="button" href="tel:{{ \App\Support\Site::telephone() }}">Call the school <span class="link-arrow" aria-hidden="true"></span></a>
    </x-page-hero>

    <div class="wrap section contact-content">
        <section class="contact-methods" aria-label="School contact details">
            <div class="contact-method">
                <span class="detail-icon"><x-heroicon-o-phone aria-hidden="true" /></span>
                <h2>Call the School</h2>
                <a href="tel:{{ \App\Support\Site::telephone() }}">{{ \App\Support\Site::phone() }}</a>
                @if (filled(\App\Support\Site::settings()?->whatsapp))
                    <a class="contact-secondary" href="https://wa.me/{{ ltrim(\App\Support\Site::settings()->whatsapp, '+') }}">Message on WhatsApp</a>
                @endif
            </div>
            <div class="contact-method">
                <span class="detail-icon"><x-heroicon-o-envelope aria-hidden="true" /></span>
                <h2>Email the School</h2>
                <a href="mailto:{{ \App\Support\Site::email() }}">{{ \App\Support\Site::email() }}</a>
            </div>
            <div class="contact-method">
                <span class="detail-icon"><x-heroicon-o-map-pin aria-hidden="true" /></span>
                <h2>Location</h2>
                <address>{{ config('site.address') }}<br>{{ config('site.location') }}, Uganda</address>
                <a class="contact-secondary" href="#school-map">See the map</a>
            </div>
        </section>

        <div class="contact-workspace">
            <section class="contact-map detail-panel" id="school-map" aria-labelledby="map-title">
                <h2 id="map-title">Find Bagimu</h2>
                <iframe title="Google Maps search for Bagimu Pre and Primary School" src="https://maps.google.com/maps?{{ http_build_query(['q' => 'Bagimu Pre and Primary School, Bbira Nakabugo, Wakiso, Uganda', 'output' => 'embed']) }}" loading="lazy" referrerpolicy="no-referrer"></iframe>
                <a class="text-link" href="{{ config('site.map') }}">Open in Google Maps <span class="link-arrow" aria-hidden="true"></span></a>
            </section>

            <section id="enquiry" aria-label="Contact the school">
                @if ($notice !== null)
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
                @else
                    <div class="detail-panel">
                        <h2>Contact the School Office</h2>
                        <p>Please call or email the school office while online enquiries are unavailable.</p>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
