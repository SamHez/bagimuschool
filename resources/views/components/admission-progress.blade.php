@props(['current'])

<ol class="admission-progress" aria-label="Application steps">
    @foreach (['Details', 'Review', 'Confirmation'] as $step)
        <li @class(['is-complete' => $loop->iteration < $current]) @if ($loop->iteration === $current) aria-current="step" @endif>
            <span class="step-number" aria-hidden="true">
                @if ($loop->iteration < $current)<x-heroicon-o-check />@else{{ $loop->iteration }}@endif
            </span>
            <span>{{ $step }}</span>
        </li>
    @endforeach
</ol>
