@php($schoolDate = now(config('workflows.timezone')))
<time class="staff-topbar-date" datetime="{{ $schoolDate->toDateString() }}">
    <x-heroicon-o-calendar-days aria-hidden="true" />
    {{ $schoolDate->format('D, j M Y') }}
</time>
