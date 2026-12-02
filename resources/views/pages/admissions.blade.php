@extends('layouts.site')

@section('content')
    <section class="admissions-band admissions-overview" aria-label="Admissions and visits">
        <div class="wrap section admissions-columns">
            <div class="detail-panel admissions-entry">
                @if (\App\Support\Site::registrationOpen())<p class="kicker registration-kicker">Registration is ongoing</p>@endif
                <h1 class="admissions-title">{{ $page['title'] }}</h1>
                @if ($intakes->isNotEmpty())
                    @if ($canApply)<p class="admissions-intro">Start your online application by choosing a class from an open intake.</p>@endif
                    <div class="available-intakes">
                        @foreach ($intakes as $intake)
                            <div>
                                <h2><x-heroicon-o-academic-cap aria-hidden="true" />{{ $intake->title() }}</h2>
                                <ul aria-label="Available classes">
                                    @foreach ($intake->classes as $class)
                                        <li>
                                            @if ($canApply)
                                                <a href="{{ route('admissions-apply', ['class' => $class->id], absolute: false) }}">{{ $class->name }} <span class="link-arrow" aria-hidden="true"></span></a>
                                            @else
                                                <span>{{ $class->name }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif
                @if ($canApply && $intakes->isNotEmpty())
                    <a class="button" href="{{ route('admissions-apply', absolute: false) }}">Start an application <span class="link-arrow" aria-hidden="true"></span></a>
                @else
                    <p>Online applications are currently unavailable. Please contact the school office to ask about current availability and how to apply.</p>
                    <a class="text-link" href="tel:{{ \App\Support\Site::telephone() }}">{{ \App\Support\Site::phone() }} <span class="link-arrow" aria-hidden="true"></span></a>
                @endif
                <x-admissions-guide />
            </div>
            <aside class="admissions-visit">
                <span class="detail-icon"><x-heroicon-o-map-pin aria-hidden="true" /></span>
                <h2>Come and see Bagimu</h2>
                <address class="admissions-visit-address">
                    {{ \App\Support\Site::address() }}<br>
                    {{ \App\Support\Site::location() }}, Uganda
                    <a class="text-link" href="{{ \App\Support\Site::mapUrl() }}">Get directions <span class="link-arrow" aria-hidden="true"></span></a>
                </address>
                <p>Ask the school office to arrange a visit so you can see the learning spaces and talk about the right starting point for your child.</p>
                <a class="button" href="{{ route('contact', ['visit' => 1], absolute: false) }}#enquiry">Request a School Visit <span class="link-arrow" aria-hidden="true"></span></a>
                <a class="text-link" href="tel:{{ \App\Support\Site::telephone() }}">{{ \App\Support\Site::phone() }}</a>
            </aside>
        </div>
    </section>

    <section class="wrap section admissions-next">
        <h2>How to apply</h2>
        @if ($admissionsNotice = \App\Support\Site::settings()?->admissions_notice)
            <p class="lead">{{ $admissionsNotice }}</p>
        @endif
        <ol class="admissions-steps">
            <li class="detail-panel"><span class="detail-icon"><x-heroicon-o-academic-cap aria-hidden="true" /></span><h3>Choose a Class</h3><p>Select an open intake and the class you want to apply for.</p></li>
            <li class="detail-panel"><span class="detail-icon"><x-heroicon-o-clipboard-document-check aria-hidden="true" /></span><h3>Review and Send</h3><p>Enter the pupil’s name and guardian contact details, then check them before submitting.</p></li>
            <li class="detail-panel"><span class="detail-icon"><x-heroicon-o-bookmark aria-hidden="true" /></span><h3>Keep Your Reference</h3><p>Use your reference when you contact the school about your application.</p></li>
        </ol>
        <div class="admissions-faq">
            <h2>Questions from Families</h2>
            <details name="admissions-faq"><summary>How do I check which classes have places?</summary><p>Look at the list above for classes currently accepting online applications. You can also call the school office.</p></details>
            <details name="admissions-faq"><summary>Can we visit before applying?</summary><p>Yes. Send a visit request or call the office to arrange a time.</p></details>
            <details name="admissions-faq"><summary>What about fees and documents?</summary><p>Contact the school office for the current fees and enrollment requirements.</p></details>
        </div>
    </section>
@endsection
