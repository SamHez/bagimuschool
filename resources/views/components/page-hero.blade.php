@props(['page', 'photo' => 'campus', 'kicker' => null, 'lead' => null, 'showBreadcrumbs' => true])

<section class="page-top" aria-labelledby="page-title">
    <x-school-photo :photo="$photo ?? 'campus'" class="page-hero-image" sizes="100vw" :priority="true" />
    <div class="wrap page-hero">
        @if ($kicker)
            <p class="kicker">{{ $kicker }}</p>
        @endif
        @if ($showBreadcrumbs)<x-breadcrumbs :page="$page" />@endif
        <h1 id="page-title">{{ $page['title'] }}</h1>
        <p class="lead">{{ $lead ?? $page['description'] }}</p>
        @if ($slot->isNotEmpty())
            <div class="actions">{{ $slot }}</div>
        @endif
    </div>
    <x-hero-wave class="page-edge" />
</section>
