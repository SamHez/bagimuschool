@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" photo="campus" lead="A school rooted in its community in Bbira–Nakabugo, Wakiso." />

    <section class="wrap section split">
        <div class="measure">
            <h2>Our story</h2>
            <p>Mr and Mrs James Kabengwa co-founded Bagimu in response to local families’ need for education. The school was built around the idea that teachers, parents and the community can work together to help children thrive.</p>
        </div>
        <blockquote class="motto-card">
            <p>“With God I can”</p>
            <footer>Bagimu’s Christian motto</footer>
        </blockquote>
    </section>

    <section class="tinted">
        <div class="wrap section split">
            <div class="measure">
                <h2>Our mission</h2>
                <p>We aim to create a warm, loving and secure environment that encourages creativity, curiosity, self-confidence and independence.</p>
            </div>
            <div class="measure">
                <h2>Working with families</h2>
                <p>We see parents as a child’s first educators. Teachers and families work together to support children’s learning, share progress and take part in school life.</p>
                <a class="text-link" href="{{ route('school-life', absolute: false) }}">Explore school life <span class="link-arrow" aria-hidden="true"></span></a>
            </div>
        </div>
    </section>

    <x-visit-band />
@endsection
