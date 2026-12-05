@props(['name', 'label', 'type' => 'text', 'required' => false, 'autocomplete' => null, 'max' => null, 'accept' => null, 'options' => []])

<div class="form-field">
    <label for="{{ $name }}">{{ $label }}</label>
    @if ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}" @required($required)
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
            <option value="">Choose an option</option>
            @foreach ($options as $option)
                <option value="{{ $option }}" @selected(old($name) === $option)>{{ $option }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="5" maxlength="{{ $max }}"
            @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>{{ old($name) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
            @if ($type !== 'file') value="{{ old($name) }}" @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($max) maxlength="{{ $max }}" @endif
            @if ($accept) accept="{{ $accept }}" @endif
            @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @endif
    @error($name)
        <p class="field-error" id="{{ $name }}-error">{{ $message }}</p>
    @enderror
</div>
