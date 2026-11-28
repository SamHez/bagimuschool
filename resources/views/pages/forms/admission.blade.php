@extends('layouts.site')

@section('content')
    <x-page-hero :page="$page" lead="Select a class, tell us how to contact you and review your application before submitting." />

    <section class="wrap section form-layout">
        @if ($intakes->isEmpty())
            <div class="detail-panel">
                <h2>Online applications are currently unavailable</h2>
                <p>Contact the school office to ask about class availability and how to apply.</p>
                <a class="button" href="{{ route('contact', absolute: false) }}">Contact Bagimu <span class="link-arrow" aria-hidden="true"></span></a>
            </div>
        @else
            <form class="detail-panel workflow-form" method="post" action="{{ route('admissions.submit', absolute: false) }}">
                @csrf
                <input type="hidden" name="submission_token" value="{{ $token }}">
                <x-workflow-errors />
                <div class="form-field">
                    <label for="selection">Intake and class</label>
                    <select id="selection" name="selection" required @error('selection') aria-invalid="true" aria-describedby="selection-error" @enderror>
                        <option value="">Choose a class</option>
                        @foreach ($intakes as $intake)
                            <optgroup label="{{ $intake->title() }}">
                                @foreach ($intake->classes as $class)
                                    <option value="{{ $class->id }}" @selected((string) old('selection') === (string) $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('selection')<p class="field-error" id="selection-error">{{ $message }}</p>@enderror
                </div>

                <x-workflow-field name="pupil_name" label="Pupil’s full name" :max="120" required />
                <x-workflow-field name="name" label="Parent or guardian’s full name" autocomplete="name" :max="120" required />
                <div class="form-row">
                    <x-workflow-field name="phone" label="Phone" type="tel" autocomplete="tel" :max="30" required />
                    <x-workflow-field name="email" label="Email (optional)" type="email" autocomplete="email" :max="254" />
                </div>
                <label class="check-field" for="guardian_declaration">
                    <input id="guardian_declaration" name="guardian_declaration" type="checkbox" value="1" required
                        @checked(old('guardian_declaration')) @error('guardian_declaration') aria-invalid="true" aria-describedby="guardian-error" @enderror>
                    <span>I am the pupil’s parent or guardian and have authority to submit this application.</span>
                </label>
                @error('guardian_declaration')<p class="field-error" id="guardian-error">{{ $message }}</p>@enderror
                <x-workflow-notice :notice="$notice" />
                <div><button type="submit" class="button" name="intent" value="review">Review application <span class="link-arrow" aria-hidden="true"></span></button></div>
            </form>
        @endif
    </section>
@endsection
