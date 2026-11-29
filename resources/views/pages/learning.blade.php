@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" :show-breadcrumbs="false" photo="early-years" lead="Children learn through play, exploration and growing independence at every stage of school." />

    <section class="wrap section">
        <div class="section-heading" data-reveal>
            <div>
                <h2>Explore our learning stages</h2>
                <p class="lead">See what Bagimu’s approach looks like in the early years and primary school.</p>
            </div>
        </div>
        <x-programme-cards />
    </section>

    <x-visit-band />
@endsection
