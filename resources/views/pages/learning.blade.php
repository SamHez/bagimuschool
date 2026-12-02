@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="outdoor-learning" lead="Children learn through play, exploration and growing independence at every stage of school." />

    <section class="academics-overview" aria-labelledby="programmes-title">
        <div class="wrap section">
            <div class="section-heading" data-reveal>
                <div>
                    <h2 id="programmes-title">Two stages of learning</h2>
                    <p class="lead">From making friends and learning through play to sharing ideas and taking on more responsibility.</p>
                </div>
            </div>
            <x-programme-cards />
        </div>
    </section>

    <x-visit-band />
@endsection
