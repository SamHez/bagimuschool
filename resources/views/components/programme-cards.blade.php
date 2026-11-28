<div class="programme-grid">
    <article class="programme-card">
        <a href="{{ route('early-years', absolute: false) }}">
            @if (\App\Support\Site::canShowPupilPhotos())
                <x-school-photo photo="early-years" sizes="(max-width: 620px) 90vw, (max-width: 1200px) 45vw, 575px" />
            @endif
            <div class="programme-copy">
                <div>
                    <h3>Early Years</h3>
                    <p>Make friends, explore and learn through play.</p>
                </div>
                <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
            </div>
        </a>
    </article>
    <article class="programme-card">
        <a href="{{ route('primary', absolute: false) }}">
            @if (\App\Support\Site::canShowPupilPhotos())
                <x-school-photo photo="primary" sizes="(max-width: 620px) 90vw, (max-width: 1200px) 45vw, 575px" />
            @endif
            <div class="programme-copy">
                <div>
                    <h3>Primary</h3>
                    <p>Build strong foundations, curiosity and confidence.</p>
                </div>
                <span class="round-arrow" aria-hidden="true"><span class="link-arrow"></span></span>
            </div>
        </a>
    </article>
</div>
