<section class="objectives-section" aria-label="Why Bagimu?">
    <svg class="objectives-ribbon" viewBox="0 0 1440 310" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        <path d="M-40 100C125 260 283 292 470 202S767 55 970 99 1241 199 1480 53" stroke="#f9d48b" stroke-width="35" />
        <path d="M-40 139C125 299 283 331 470 241S767 94 970 138 1241 238 1480 92" stroke="#cd798d" stroke-width="3" stroke-dasharray="8 10" />
    </svg>
    <div class="wrap section">
        <div class="objectives-intro" data-reveal>
            <p class="kicker">What we work towards</p>
            <h2>Why Bagimu?</h2>
            <p class="lead">We help children learn to express themselves, look after each other and take on new challenges.</p>
        </div>
        <div class="objectives-carousel" data-track-slider data-track-auto>
            <div class="objectives-track slide-track" data-slide-track id="school-objectives-{{ request()->route()->getName() }}" tabindex="0" aria-label="School objectives">
                @foreach (config('school-content.objectives') as $objective)
                    <article class="objective-card">
                        @if (\App\Support\Site::canShowPupilPhotos())
                            <x-school-photo :photo="$objective['photo']" sizes="(max-width: 720px) 85vw, (max-width: 960px) 45vw, 33vw" />
                        @endif
                        <div><h3>{{ $objective['title'] }}</h3><p>{{ $objective['text'] }}</p></div>
                    </article>
                @endforeach
            </div>
            <div class="slider-buttons objectives-controls" data-track-controls hidden>
                <button type="button" data-track-step="-1" aria-controls="school-objectives-{{ request()->route()->getName() }}" aria-label="Previous objectives"><span class="link-arrow arrow-prev" aria-hidden="true"></span></button>
                <button type="button" data-track-step="1" aria-controls="school-objectives-{{ request()->route()->getName() }}" aria-label="Next objectives"><span class="link-arrow" aria-hidden="true"></span></button>
            </div>
        </div>
    </div>
</section>
