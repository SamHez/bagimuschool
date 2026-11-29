@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" :show-breadcrumbs="false" :photo="$name">
        <a class="button" href="{{ route('admissions', absolute: false) }}">Explore admissions <span class="link-arrow" aria-hidden="true"></span></a>
    </x-page-hero>

    <section class="wrap section split">
        @if ($name === 'early-years')
            <div class="measure">
                <h2>Learning through play</h2>
                <p>Children explore different materials and situations, ask questions and share what they discover. Play gives them room to use their imagination and practise new ways of expressing themselves. Ask the admissions office about Day Care, Baby, Middle and Top classes and which entry point fits your child.</p>
            </div>
            <div class="detail-panel">
                <h3>What we encourage</h3>
                <ul class="feature-list">
                    <li>Language, listening and social interaction</li>
                    <li>Sharing, taking turns and making friends</li>
                    <li>Curiosity, movement and creativity</li>
                </ul>
            </div>
        @else
            <div class="measure">
                <h2>Growing in independence</h2>
                <p>As pupils progress, we encourage them to explain their ideas, listen to others and take responsibility for everyday tasks. They build confidence through opportunities to explore, cooperate and succeed.</p>
            </div>
            <div class="detail-panel">
                <h3>What we encourage</h3>
                <ul class="feature-list">
                    <li>Clear communication and independent thinking</li>
                    <li>Cooperation, respect and self-discipline</li>
                    <li>Curiosity about the world around us</li>
                </ul>
            </div>
        @endif
    </section>

    <x-visit-band />
@endsection
