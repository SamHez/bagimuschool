@extends('layouts.site')

@section('content')
    <section class="admissions-band">
        <div class="wrap section admissions-columns">
            @if ($intakes->isEmpty())
                <div class="detail-panel">
                    <h1 class="admissions-title">Apply for admission</h1>
                    <h2>Online applications are currently unavailable</h2>
                    <p>Contact the school office to ask about class availability and how to apply.</p>
                    <a class="button" href="{{ route('contact', absolute: false) }}">Contact Bagimu <span class="link-arrow" aria-hidden="true"></span></a>
                </div>
            @else
                <div>
                    <x-admission-progress :current="1" />
                    <form class="detail-panel workflow-form" method="post" action="{{ route('admissions.submit', absolute: false) }}">
                        @csrf
                        <input type="hidden" name="submission_token" value="{{ $token }}">
                        <div>
                            <h1 class="admissions-title">Apply for admission</h1>
                            <h2>Pupil and guardian details</h2>
                            <p>Use a phone number where the school can reach you. The school office can arrange the learner’s passport photograph and any other documents after reviewing your application.</p>
                        </div>
                        <x-workflow-errors />
                        <div class="form-field">
                            <label for="selection">Intake and class</label>
                            <select id="selection" name="selection" required @error('selection') aria-invalid="true" aria-describedby="selection-error" @enderror>
                                <option value="">Choose a class</option>
                                @foreach ($intakes as $intake)
                                    <optgroup label="{{ $intake->title() }}">
                                        @foreach ($intake->classes as $class)
                                            <option value="{{ $class->id }}" @selected((string) old('selection', $selectedClass) === (string) $class->id)>{{ $class->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('selection')<p class="field-error" id="selection-error">{{ $message }}</p>@enderror
                        </div>

                        <x-submission-profile-fields :kind="\App\Enums\SubmissionKind::Admission" />
                        <h2>Parent or guardian signing the application</h2>
                        <p>If you go back to edit after reviewing, re-enter any national identification numbers you want to provide.</p>
                        <x-workflow-field name="name" label="Parent or guardian’s full name" autocomplete="name" :max="120" required />
                        <div class="form-row">
                            <x-workflow-field name="phone" label="Phone" type="tel" autocomplete="tel" :max="30" required />
                            <x-workflow-field name="email" label="Email for your confirmation" type="email" autocomplete="email" :max="254" required />
                        </div>
                        <label class="check-field" for="guardian_declaration">
                            <input id="guardian_declaration" name="guardian_declaration" type="checkbox" value="1" required
                                @checked(old('guardian_declaration')) @error('guardian_declaration') aria-invalid="true" aria-describedby="guardian-error" @enderror>
                            <span>I am the pupil’s parent or guardian and have authority to submit this application. I confirm that the details are accurate and consent to the school using my child’s information to process this application.</span>
                        </label>
                        @error('guardian_declaration')<p class="field-error" id="guardian-error">{{ $message }}</p>@enderror
                        <x-workflow-notice :notice="$notice" />
                        <div><button type="submit" class="button" name="intent" value="review">Review application <span class="link-arrow" aria-hidden="true"></span></button></div>
                    </form>
                </div>
            @endif
            <aside class="admissions-visit">
                <span class="detail-icon"><x-heroicon-o-chat-bubble-left-right aria-hidden="true" /></span>
                <h2>Need a hand?</h2>
                <p>Call the office if you need help choosing a class or completing the form. You can request a visit to get to know the school.</p>
                <a class="button" href="{{ route('contact', ['visit' => 1], absolute: false) }}#enquiry">Request a School Visit</a>
                <a class="text-link" href="tel:{{ \App\Support\Site::telephone() }}">{{ \App\Support\Site::phone() }}</a>
            </aside>
        </div>
    </section>
@endsection
