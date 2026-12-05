@extends('layouts.site')

@section('content')
    <section class="admissions-band">
        <div class="wrap section form-layout">
            <x-admission-progress :current="2" />
            <form class="detail-panel workflow-form" method="post" action="{{ route('admissions.submit', absolute: false) }}">
                @csrf
                <input type="hidden" name="submission_token" value="{{ $token }}">
                <input type="hidden" name="review_identifiers" value="{{ $reviewIdentifiers }}">
                @foreach (\Illuminate\Support\Arr::except($data, ['intent', 'submission_token']) as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <div><h1 class="admissions-title">Review your application</h1><p>Confirm the learner’s details and the guardian’s contact information. The school records the date when you submit.</p></div>
                <dl class="review-list">
                    <dt>Intake</dt><dd>{{ $class->intake->title() }}</dd>
                    <dt>Class</dt><dd>{{ $class->name }}</dd>
                    <dt>School</dt><dd>{{ config('site.name') }}</dd>
                    <dt>School district</dt><dd>Wakiso</dd>
                    <dt>School sub-county</dt><dd>Completed by the school office</dd>
                    <dt>Education level</dt><dd>{{ \App\Models\IntakeClass::educationLevel($class->name) }}</dd>
                    <dt>Parent or guardian</dt><dd>{{ $data['name'] }}</dd>
                    <dt>Phone</dt><dd>{{ $data['phone'] }}</dd>
                    @if (filled($data['email'] ?? null))<dt>Email</dt><dd>{{ $data['email'] }}</dd>@endif
                </dl>
                @foreach (\App\Support\SubmissionFields::sections(\App\Enums\SubmissionKind::Admission) as $title => $fields)
                    <section>
                        <h2>{{ $title }}</h2>
                        <dl class="review-list">
                            @foreach ($fields as $name => $field)
                                @if (filled($profile[$name] ?? null))
                                    <dt>{{ $field[0] }}</dt>
                                    <dd>{{ str_ends_with($name, '_nin') ? 'Provided' : $profile[$name] }}</dd>
                                @endif
                            @endforeach
                        </dl>
                    </section>
                @endforeach
                <x-turnstile action="admission" />
                <div class="actions">
                    <button type="submit" class="button" name="intent" value="submit">Send application <span class="link-arrow" aria-hidden="true"></span></button>
                    <button type="submit" class="text-link form-edit" name="intent" value="edit">Edit details</button>
                </div>
            </form>
        </div>
    </section>
@endsection
