@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="admissions" lead="Find out about places, school requirements and visiting Bagimu.">
        @if ($canApply && $intakes->isNotEmpty())
            <a class="button" href="{{ route('admissions-apply', absolute: false) }}">Start an application <span class="link-arrow" aria-hidden="true"></span></a>
        @else
            <a class="button" href="tel:{{ \App\Support\Site::telephone() }}">Call the school office <span class="link-arrow" aria-hidden="true"></span></a>
        @endif
        <a class="text-link" href="{{ route('contact', ['visit' => 1], absolute: false) }}#enquiry">Plan a visit <span class="link-arrow" aria-hidden="true"></span></a>
    </x-page-hero>

    <section class="wrap section split admissions-info">
        <div class="measure">
            <h2>How to get started</h2>
            @if ($admissionsNotice = \App\Support\Site::settings()?->admissions_notice)
                <p>{{ $admissionsNotice }}</p>
            @endif
            <ol class="steps">
                <li><strong>Ask about a place.</strong><p>Tell the office which class you are interested in and when you would like your child to start.</p></li>
                <li><strong>Confirm the current requirements.</strong><p>Ask about fees, documents and any items your child will need.</p></li>
                <li><strong>Arrange a visit.</strong><p>Contact the office for directions and a suitable time to come to the school.</p></li>
            </ol>
        </div>
        <aside class="detail-panel">
            <h3>Online applications</h3>
            @if ($canApply && $intakes->isNotEmpty())
                <ul class="feature-list">
                    @foreach ($intakes as $intake)
                        <li><strong>{{ $intake->title() }}</strong><br>{{ $intake->classes->pluck('name')->join(', ') }}</li>
                    @endforeach
                </ul>
                <a class="text-link" href="{{ route('admissions-apply', absolute: false) }}">Choose an intake and class <span class="link-arrow" aria-hidden="true"></span></a>
            @else
                <p>Online applications are currently unavailable. Please contact the school office to ask about current availability and how to apply.</p>
                <a class="text-link" href="tel:{{ \App\Support\Site::telephone() }}">{{ \App\Support\Site::phone() }} <span class="link-arrow" aria-hidden="true"></span></a>
            @endif
        </aside>
    </section>
@endsection
