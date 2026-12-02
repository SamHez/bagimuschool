@extends('layouts.site')

@section('content')
    <section class="admissions-band">
        <div class="wrap section form-layout">
            <x-admission-progress :current="2" />
            <form class="detail-panel workflow-form" method="post" action="{{ route('admissions.submit', absolute: false) }}">
                @csrf
                <input type="hidden" name="submission_token" value="{{ $token }}">
                @foreach (\Illuminate\Support\Arr::except($data, ['intent', 'submission_token']) as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <div><h1 class="admissions-title">Review your application</h1><p>Confirm the class and guardian contact details before you send the application.</p></div>
                <dl class="review-list">
                    <dt>Intake</dt><dd>{{ $class->intake->title() }}</dd>
                    <dt>Class</dt><dd>{{ $class->name }}</dd>
                    <dt>Pupil</dt><dd>{{ $data['pupil_name'] }}</dd>
                    <dt>Parent or guardian</dt><dd>{{ $data['name'] }}</dd>
                    <dt>Phone</dt><dd>{{ $data['phone'] }}</dd>
                    @if (filled($data['email'] ?? null))<dt>Email</dt><dd>{{ $data['email'] }}</dd>@endif
                </dl>
                <x-turnstile action="admission" />
                <div class="actions">
                    <button type="submit" class="button" name="intent" value="submit">Send application <span class="link-arrow" aria-hidden="true"></span></button>
                    <button type="submit" class="text-link form-edit" name="intent" value="edit">Edit details</button>
                </div>
            </form>
        </div>
    </section>
@endsection
