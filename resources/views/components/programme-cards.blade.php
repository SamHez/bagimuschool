<div class="programme-grid">
    @foreach ([
        ['route' => 'early-years', 'name' => 'Early Years', 'photo' => 'play-together', 'icon' => 'heroicon-o-sparkles', 'summary' => 'Make friends, try new things and learn through play.'],
        ['route' => 'primary', 'name' => 'Primary', 'photo' => 'outdoor-learning', 'icon' => 'heroicon-o-academic-cap', 'summary' => 'Build strong foundations and grow into an independent learner.'],
    ] as $programme)
        <article class="programme-card">
            <a href="{{ route($programme['route'], absolute: false) }}">
                <x-school-photo :photo="$programme['photo']" sizes="(max-width: 720px) 90vw, (max-width: 1200px) 45vw, 560px" />
                <div class="programme-copy">
                    <div>
                        <h3><x-dynamic-component :component="$programme['icon']" aria-hidden="true" /> {{ $programme['name'] }}</h3>
                        <p>{{ $programme['summary'] }}</p>
                    </div>
                    <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
                </div>
            </a>
        </article>
    @endforeach
</div>
