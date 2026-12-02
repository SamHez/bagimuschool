@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" :photo="$name" />

    @php
        $earlyYears = $name === 'early-years';
        $skills = $earlyYears ? [
            'chat-bubble-left-right' => 'Language, listening and social interaction',
            'user-group' => 'Sharing, taking turns and making friends',
            'sparkles' => 'Curiosity, movement and creativity',
        ] : [
            'chat-bubble-left-right' => 'Clear communication and independent thinking',
            'user-group' => 'Cooperation, respect and self-discipline',
            'sparkles' => 'Curiosity about the world around us',
        ];
    @endphp
    <section class="wrap section split programme-detail">
        <div class="measure">
            <span class="detail-icon"><x-dynamic-component :component="$earlyYears ? 'heroicon-o-puzzle-piece' : 'heroicon-o-academic-cap'" aria-hidden="true" /></span>
            @if ($earlyYears)
                <h2>Learning through play</h2>
                <p>Children explore different materials and situations, ask questions and share what they discover. Play gives them room to use their imagination and practise new ways of expressing themselves. Ask the admissions office about Day Care, Baby, Middle and Top classes and which entry point fits your child.</p>
            @else
                <h2>Growing in independence</h2>
                <p>As pupils progress, we encourage them to explain their ideas, listen to others and take responsibility for everyday tasks. They build confidence through opportunities to explore, cooperate and succeed.</p>
            @endif
        </div>
        <div class="detail-panel programme-skills">
            <h3>What we encourage</h3>
            <ul>
                @foreach ($skills as $icon => $skill)
                    <li><span class="detail-icon"><x-dynamic-component :component="'heroicon-o-'.$icon" aria-hidden="true" /></span>{{ $skill }}</li>
                @endforeach
            </ul>
            <a class="button" href="{{ route('admissions', absolute: false) }}">Explore admissions <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
    </section>

    <x-visit-band />
@endsection
