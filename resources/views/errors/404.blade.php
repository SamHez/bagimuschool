@extends('layouts.site')

@section('content')
    <section class="wrap section measure">
        <h1>Page unavailable</h1>
        <p class="lead">This page may have moved or may no longer be available.</p>
        <div class="actions">
            <a class="button" href="{{ route('home', absolute: false) }}">Back to Home <span class="link-arrow" aria-hidden="true"></span></a>
            <a class="text-link" href="{{ route('contact', absolute: false) }}">Contact the school <span class="link-arrow" aria-hidden="true"></span></a>
        </div>
    </section>
@endsection
