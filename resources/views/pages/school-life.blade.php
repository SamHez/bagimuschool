@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="classroom" lead="Children, teachers and parents all play a part in the life of the school.">
        <a class="button" href="{{ route('gallery', absolute: false) }}">View the gallery <span class="link-arrow" aria-hidden="true"></span></a>
    </x-page-hero>

    <section class="wrap section split">
        <div class="measure">
            <h2>Growing together</h2>
            <p>Children practise sharing, taking turns and working together in everyday school activities. Teachers encourage curiosity, respect and a growing sense of responsibility.</p>
        </div>
        <div class="detail-panel">
            <h3>Families in school life</h3>
            <p>Bagimu’s school community includes families. Parents take part in activities such as sports days, academic days and visiting days.</p>
        </div>
    </section>

    <x-visit-band />
@endsection
