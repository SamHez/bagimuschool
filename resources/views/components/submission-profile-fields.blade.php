@props(['kind'])

@foreach (\App\Support\SubmissionFields::sections($kind) as $title => $fields)
    <fieldset class="submission-fieldset">
        <legend>{{ $title }}</legend>
        <div class="form-row">
            @foreach ($fields as $name => $field)
                @php([$label, $type, $required] = $field)
                <x-workflow-field :name="$name" :label="$label" :type="$type" :required="$required"
                    :max="is_int($field[3] ?? null) ? $field[3] : null"
                    :options="is_array($field[3] ?? null) ? $field[3] : []" />
            @endforeach
        </div>
    </fieldset>
@endforeach
