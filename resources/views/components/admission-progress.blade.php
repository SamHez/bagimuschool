@props(['current'])

<ol class="admission-progress" aria-label="Application steps">
    @foreach (['Details', 'Review', 'Confirmation'] as $step)
        <li @if ($loop->iteration === $current) aria-current="step" @endif>
            <span>{{ $loop->iteration }}</span>{{ $step }}
        </li>
    @endforeach
</ol>
