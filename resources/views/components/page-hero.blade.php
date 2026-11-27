@props(['page', 'photo' => null, 'kicker' => null, 'lead' => null])

@php($showPhoto = $photo && ($photo === 'campus' || \App\Support\Site::canShowPupilPhotos()))

<div class="page-top">
    <x-breadcrumbs :page="$page" />
    <section class="wrap page-hero {{ $showPhoto ? 'with-photo' : '' }}" aria-labelledby="page-title">
        <div>
            @if ($kicker)
                <p class="kicker">{{ $kicker }}</p>
            @endif
            <h1 id="page-title">{{ $page['title'] }}</h1>
            <p class="lead">{{ $lead ?? $page['description'] }}</p>
            @if ($slot->isNotEmpty())
                <div class="actions">{{ $slot }}</div>
            @endif
        </div>
        @if ($showPhoto)
            <x-school-photo :photo="$photo" class="page-photo" :priority="true" />
        @endif
    </section>
</div>
