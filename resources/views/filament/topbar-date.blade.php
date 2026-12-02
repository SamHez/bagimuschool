@php($schoolDate = now(config('workflows.timezone')))
<time class="staff-topbar-date" datetime="{{ $schoolDate->toAtomString() }}">
    <x-heroicon-o-calendar-days aria-hidden="true" />
    <span>{{ $schoolDate->format('D, j M Y') }}<small>{{ $schoolDate->format('g:i a') }} EAT</small></span>
</time>
